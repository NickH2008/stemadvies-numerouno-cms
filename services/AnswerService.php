<?php

namespace services;

use InvalidArgumentException;
use repositories\PartiesRepository;
use repositories\StatementsRepository;

class AnswerService
{
    private const NEUTRAL_ZONE = 0.15;

    private $partiesRepository;
    private $statementRepo;

    public function __construct()
    {
        $this->partiesRepository = new PartiesRepository();
        $this->statementRepo     = new StatementsRepository();
    }

    public function getResult(array $answers): array
    {
        $this->validate($answers);

        $statements = $this->statementRepo->findActiveByIds(array_column($answers, 'id'));
        $positions  = $this->partiesRepository->getAllPositions();
        $parties    = $this->partiesRepository->getAllParties();

        // 1. 用户在指南针上的位置
        [$x, $y] = $this->calculateCoordinates($answers, $statements);

        // 2. 每个党派的匹配度
        $results = [];
        foreach ($parties as $party) {
            $pid = (int)$party['id'];

            $total = 0.0;   // 双方都有意见的陈述的权重总和
            $agree = 0.0;   // 其中立场一致的权重总和

            foreach ($answers as $a) {
                if ($a['answer'] === 0) continue;

                $s = $statements[$a['id']] ?? null;
                if (!$s) continue;

                $pos = $positions[$pid][$a['id']] ?? 0;
                if ($pos === 0) continue;

                $total += $s['weight'];
                if ($pos === $a['answer']) {
                    $agree += $s['weight'];
                }
            }

            $results[] = [
                'id'         => $pid,
                'name'       => $party['name'] ?? null,
                'short_name' => $party['short_name'] ?? null,
                'match_pct'  => $total > 0 ? round(100 * $agree / $total, 1) : 0.0,
            ];
        }

        // 3. 匹配度从高到低排序
        usort($results, fn($a, $b) => $b['match_pct'] <=> $a['match_pct']);

        return [
            'x'        => round($x, 3),
            'y'        => round($y, 3),
            'quadrant' => $this->quadrantLabel($x, $y),
            'parties'  => $results,
        ];
    }

    private function calculateCoordinates(array $answers, array $statements): array
    {
        $sum = [1 => 0.0, 2 => 0.0];   // Σ(answer × axis_dir × weight)
        $w   = [1 => 0.0, 2 => 0.0];   // Σ(weight)

        foreach ($answers as $a) {
            $s = $statements[$a['id']] ?? null;
            if (!$s) continue;

            $axis = $s['axis_id'];
            $sum[$axis] += $a['answer'] * $s['axis_dir'] * $s['weight'];
            $w[$axis]   += $s['weight'];
        }

        $x = $w[1] > 0 ? $sum[1] / $w[1] : 0.0;
        $y = $w[2] > 0 ? $sum[2] / $w[2] : 0.0;

        return [$x, $y];
    }

    private function quadrantLabel(float $x, float $y): array
    {
        $economic = abs($x) < self::NEUTRAL_ZONE ? 'Centrum' : ($x < 0 ? 'Links' : 'Rechts');
        $cultural = abs($y) < self::NEUTRAL_ZONE ? 'Centrum' : ($y < 0 ? 'Conservatief' : 'Progressief');

        return [
            'economic' => $economic,
            'cultural' => $cultural,
            'label'    => $economic === 'Centrum' && $cultural === 'Centrum'
                ? 'Centrum'
                : "$economic / $cultural",
        ];
    }

    private function validate(array $answers): void
    {
        if (empty($answers)) {
            throw new InvalidArgumentException('No answers');
        }

        foreach ($answers as $a) {
            if (!is_array($a)
                || !isset($a['id'], $a['answer'])
                || !is_int($a['id'])
                || !in_array($a['answer'], [-1, 0, 1], true)) {
                throw new InvalidArgumentException('Invalid answer');
            }
        }

        $ids = array_column($answers, 'id');
        if (count($ids) !== count(array_unique($ids))) {
            throw new InvalidArgumentException('Duplicate statement id');
        }
    }
}