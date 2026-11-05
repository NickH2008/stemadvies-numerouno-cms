<?php

namespace services;

use InvalidArgumentException;
use repositories\PartiesRepository;
use repositories\StatementsRepository;

/**
 * Calculates the voting-advice result from a user's answers.
 *
 * Answers are never stored: the app sends them in the request,
 * this service calculates the result on the fly and returns it.
 */
class AnswerService
{
    /**
     * A compass coordinate with an absolute value below this threshold
     * is treated as "Centrum" instead of being forced into a quadrant.
     */
    private const NEUTRAL_ZONE = 0.15;

    private $partiesRepository;
    private $statementRepo;
    private StatisticsService $statisticsService;

    public function __construct()
    {
        $this->partiesRepository = new PartiesRepository();
        $this->statementRepo     = new StatementsRepository();
        $this->statisticsService = new StatisticsService();
    }

    /**
     * Calculates the full result for a set of answers.
     *
     * @param array $answers List of ['id' => int, 'answer' => -1|0|1],
     *                       where 1 = agree, 0 = no opinion, -1 = disagree.
     * @return array The user's compass position, quadrant label and
     *               the parties sorted by match percentage (highest first).
     * @throws InvalidArgumentException When the answers are malformed.
     */
    public function getResult(array $answers): array
    {
        // Reject malformed input before touching the database.
        $this->validate($answers);

        // Load only the statements the user answered (active ones),
        // keyed by statement id: [id => ['axis_id', 'axis_dir', 'weight']].
        $statements = $this->statementRepo->findActiveByIds(array_column($answers, 'id'));

        // All party positions, keyed as $positions[partyId][statementId].
        $positions  = $this->partiesRepository->getAllPositions();
        $parties    = $this->partiesRepository->getAllParties();

        // 1. The user's position on the political compass.
        [$x, $y] = $this->calculateCoordinates($answers, $statements);

        // 2. Match percentage for every party.
        $results = [];
        foreach ($parties as $party) {
            $pid = (int)$party['id'];

            $total = 0.0;   // Total weight of statements where BOTH user and party have an opinion.
            $agree = 0.0;   // Part of that weight where their positions are identical.

            foreach ($answers as $a) {
                // The user has no opinion: this statement is ignored.
                if ($a['answer'] === 0) continue;

                // Statement does not exist or is inactive: ignore it.
                $s = $statements[$a['id']] ?? null;
                if (!$s) continue;

                // Missing position data is treated as "no opinion" (0).
                $pos = $positions[$pid][$a['id']] ?? 0;

                // The party has no opinion (or no data): ignore it.
                if ($pos === 0) continue;

                // Both have an opinion, so it counts toward the denominator.
                $total += $s['weight'];

                // Same position: it also counts toward the numerator.
                if ($pos === $a['answer']) {
                    $agree += $s['weight'];
                }
            }

            $results[] = [
                'id'         => $pid,
                'name'       => $party['name'] ?? null,
                'short_name' => $party['short_name'] ?? null,
                // Avoid division by zero when there is no shared opinion at all.
                'match_pct'  => $total > 0 ? round(100 * $agree / $total, 1) : 0.0,
            ];
        }

        // 3. Sort by match percentage, highest first.
        usort($results, fn($a, $b) => $b['match_pct'] <=> $a['match_pct']);

        $quadrant = $this->quadrantLabel($x, $y);
        $topPartyId = !empty($results) ? (int)$results[0]['id'] : null;

        // Store anonymous results and answers for aggregated statistics
        try {
            $this->statisticsService->saveSubmission($x, $y, $quadrant['label'] ?? null, $topPartyId, $answers);
        } catch (\Throwable $e) {
            // Logging or graceful continuation so user result is never blocked
            error_log('Failed saving anonymous submission: ' . $e->getMessage());
        }

        $average = $this->statisticsService->getAverageCoordinates();

        return [
            'x'        => round($x, 3),
            'y'        => round($y, 3),
            'quadrant' => $quadrant,
            'parties'  => $results,
            'average'  => $average,
        ];
    }

    /**
     * Calculates the user's coordinates on the two compass axes.
     *
     * Formula per axis: sum(answer * axis_dir * weight) / sum(weight).
     * The denominator also includes statements answered with 0, which
     * matches the formula used by the v_party_coordinates database view.
     *
     * @param array $answers    Validated user answers.
     * @param array $statements Active statements keyed by id.
     * @return array [$x, $y], each between -1 and +1.
     */
    private function calculateCoordinates(array $answers, array $statements): array
    {
        $sum = [1 => 0.0, 2 => 0.0];   // Numerator per axis: sum(answer * axis_dir * weight).
        $w   = [1 => 0.0, 2 => 0.0];   // Denominator per axis: sum(weight).

        foreach ($answers as $a) {
            // Skip statements that do not exist or are inactive.
            $s = $statements[$a['id']] ?? null;
            if (!$s) continue;

            $axis = $s['axis_id'];
            $sum[$axis] += $a['answer'] * $s['axis_dir'] * $s['weight'];
            $w[$axis]   += $s['weight'];
        }

        // If an axis has no statements at all, fall back to 0 (the centre).
        $x = $w[1] > 0 ? $sum[1] / $w[1] : 0.0;   // Economic axis: -1 = Links, +1 = Rechts.
        $y = $w[2] > 0 ? $sum[2] / $w[2] : 0.0;   // Cultural axis: -1 = Conservatief, +1 = Progressief.

        return [$x, $y];
    }

    /**
     * Converts compass coordinates into a readable label.
     *
     * Values close to 0 become "Centrum" so that people near the middle
     * are not forced into a quadrant.
     *
     * @return array ['economic' => string, 'cultural' => string, 'label' => string]
     */
    private function quadrantLabel(float $x, float $y): array
    {
        $economic = abs($x) < self::NEUTRAL_ZONE ? 'Centrum' : ($x < 0 ? 'Links' : 'Rechts');
        $cultural = abs($y) < self::NEUTRAL_ZONE ? 'Centrum' : ($y < 0 ? 'Conservatief' : 'Progressief');

        return [
            'economic' => $economic,
            'cultural' => $cultural,
            // Show a single "Centrum" when both axes are neutral.
            'label'    => $economic === 'Centrum' && $cultural === 'Centrum'
                ? 'Centrum'
                : "$economic / $cultural",
        ];
    }

    /**
     * Validates the answers sent by the client.
     *
     * Rules: not empty, every item has an integer 'id' and an 'answer'
     * of exactly -1, 0 or 1, and no statement id appears twice.
     *
     * @throws InvalidArgumentException When any rule is broken.
     */
    private function validate(array $answers): void
    {
        if (empty($answers)) {
            throw new InvalidArgumentException('No answers');
        }

        foreach ($answers as $a) {
            // Strict checks: is_int and in_array(..., true) reject strings like "1".
            if (!is_array($a)
                || !isset($a['id'], $a['answer'])
                || !is_int($a['id'])
                || !in_array($a['answer'], [-1, 0, 1], true)) {
                throw new InvalidArgumentException('Invalid answer');
            }
        }

        // The same statement must not be answered twice, otherwise it would be counted twice.
        $ids = array_column($answers, 'id');
        if (count($ids) !== count(array_unique($ids))) {
            throw new InvalidArgumentException('Duplicate statement id');
        }
    }
}