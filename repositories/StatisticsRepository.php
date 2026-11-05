<?php

namespace repositories;

use controllers\DatabaseController;

class StatisticsRepository
{
    private DatabaseController $db;

    public function __construct()
    {
        $this->db = new DatabaseController();
    }

    /**
     * Saves an anonymous submission and the associated statement answers.
     * Absolutely no personal information is collected or stored.
     */
    public function saveSubmission(float $x, float $y, ?string $quadrant, ?int $topPartyId, array $answers): int
    {
        $sql = "INSERT INTO stemwijzer_submissions (x_coordinate, y_coordinate, quadrant, top_party_id)
                VALUES (:x, :y, :quadrant, :top_party_id)";

        $success = $this->db->save($sql, [
            ':x' => round($x, 3),
            ':y' => round($y, 3),
            ':quadrant' => $quadrant,
            ':top_party_id' => $topPartyId,
        ]);

        if (!$success) {
            return 0;
        }

        $submissionId = (int)$this->db->lastInsertId();

        if ($submissionId > 0 && !empty($answers)) {
            $insertSql = "INSERT INTO stemwijzer_submission_answers (submission_id, statement_id, answer)
                          VALUES (:submission_id, :statement_id, :answer)";

            foreach ($answers as $a) {
                if (!isset($a['id'], $a['answer'])) {
                    continue;
                }

                $this->db->save($insertSql, [
                    ':submission_id' => $submissionId,
                    ':statement_id'  => (int)$a['id'],
                    ':answer'        => (int)$a['answer'],
                ]);
            }
        }

        return $submissionId;
    }

    /**
     * Returns the overall average coordinates of all completed submissions.
     */
    public function getAverageCoordinates(): ?array
    {
        $sql = "SELECT COUNT(*) AS total, AVG(x_coordinate) AS avg_x, AVG(y_coordinate) AS avg_y
                FROM stemwijzer_submissions";

        $rows = $this->db->read($sql);
        if (empty($rows) || (int)($rows[0]['total'] ?? 0) === 0) {
            return [
                'total' => 0,
                'x' => 0.0,
                'y' => 0.0,
            ];
        }

        return [
            'total' => (int)$rows[0]['total'],
            'x' => round((float)$rows[0]['avg_x'], 3),
            'y' => round((float)$rows[0]['avg_y'], 3),
        ];
    }

    /**
     * Summary overview for the superadmin dashboard and statistics page.
     */
    public function getOverview(): array
    {
        $avg = $this->getAverageCoordinates();
        $total = $avg['total'] ?? 0;

        // Quadrant distribution (normalized into 4 primary quadrants + Centrum)
        $quadrants = [
            'Links / Progressief'  => 0,
            'Rechts / Progressief' => 0,
            'Links / Conservatief' => 0,
            'Rechts / Conservatief'=> 0,
            'Centrum'              => 0,
        ];

        if ($total > 0) {
            $rows = $this->db->read("
                SELECT 
                    SUM(CASE WHEN ABS(x_coordinate) < 0.15 AND ABS(y_coordinate) < 0.15 THEN 1 ELSE 0 END) AS centrum,
                    SUM(CASE WHEN NOT (ABS(x_coordinate) < 0.15 AND ABS(y_coordinate) < 0.15) AND x_coordinate < 0 AND y_coordinate >= 0 THEN 1 ELSE 0 END) AS links_prog,
                    SUM(CASE WHEN NOT (ABS(x_coordinate) < 0.15 AND ABS(y_coordinate) < 0.15) AND x_coordinate >= 0 AND y_coordinate >= 0 THEN 1 ELSE 0 END) AS rechts_prog,
                    SUM(CASE WHEN NOT (ABS(x_coordinate) < 0.15 AND ABS(y_coordinate) < 0.15) AND x_coordinate < 0 AND y_coordinate < 0 THEN 1 ELSE 0 END) AS links_cons,
                    SUM(CASE WHEN NOT (ABS(x_coordinate) < 0.15 AND ABS(y_coordinate) < 0.15) AND x_coordinate >= 0 AND y_coordinate < 0 THEN 1 ELSE 0 END) AS rechts_cons
                FROM stemwijzer_submissions
            ");

            if (!empty($rows)) {
                $r = $rows[0];
                $quadrants['Links / Progressief']   = (int)($r['links_prog'] ?? 0);
                $quadrants['Rechts / Progressief']  = (int)($r['rechts_prog'] ?? 0);
                $quadrants['Links / Conservatief']  = (int)($r['links_cons'] ?? 0);
                $quadrants['Rechts / Conservatief'] = (int)($r['rechts_cons'] ?? 0);
                $quadrants['Centrum']               = (int)($r['centrum'] ?? 0);
            }
        }

        // Top parties distribution
        $topParties = [];
        if ($total > 0) {
            $pRows = $this->db->read("
                SELECT p.id, p.name, p.short_name, COUNT(s.id) AS match_count
                FROM stemwijzer_submissions s
                JOIN stemwijzer_parties p ON p.id = s.top_party_id
                GROUP BY p.id, p.name, p.short_name
                ORDER BY match_count DESC
            ");

            foreach ($pRows as $pr) {
                $cnt = (int)$pr['match_count'];
                $topParties[] = [
                    'id' => (int)$pr['id'],
                    'name' => $pr['name'],
                    'short_name' => $pr['short_name'],
                    'count' => $cnt,
                    'percentage' => round(($cnt / $total) * 100, 1),
                ];
            }
        }

        return [
            'total_submissions' => $total,
            'average_x' => $avg['x'] ?? 0.0,
            'average_y' => $avg['y'] ?? 0.0,
            'quadrants' => $quadrants,
            'top_parties' => $topParties,
        ];
    }

    /**
     * Aggregated statistics per political quadrant for the Spider / Radar chart.
     * Computes the 4 quadrant points (Progressief-Rechts, Conservatief-Rechts,
     * Conservatief-Links, Progressief-Links) based on strict quadrant alignment
     * and magnitude, amplified so dominant political stances are bold and clearly visible.
     */
    public function getRadarData(): array
    {
        $labels = [
            'Progressief - Rechts',
            'Conservatief - Rechts',
            'Conservatief - Links',
            'Progressief - Links',
        ];

        // 1. Voter submissions
        $submissions = $this->db->read("SELECT x_coordinate AS x, y_coordinate AS y FROM stemwijzer_submissions");
        $totalSubmissions = count($submissions);

        $voterScores = [0.0, 0.0, 0.0, 0.0];

        if ($totalSubmissions > 0) {
            $sumProgRechts = 0.0;
            $sumConsRechts = 0.0;
            $sumConsLinks  = 0.0;
            $sumProgLinks  = 0.0;

            foreach ($submissions as $sub) {
                $x = (float)$sub['x'];
                $y = (float)$sub['y'];

                // Magnitude from center (0.0 to 1.0)
                $mag = min(1.0, sqrt(($x * $x + $y * $y) / 2.0) * 1.35);

                // Strict quadrant isolation: only positive alignment in that quadrant counts
                if ($x >= 0 && $y >= 0) {
                    $sumProgRechts += $mag;
                }
                if ($x >= 0 && $y <= 0) {
                    $sumConsRechts += $mag;
                }
                if ($x <= 0 && $y <= 0) {
                    $sumConsLinks += $mag;
                }
                if ($x <= 0 && $y >= 0) {
                    $sumProgLinks += $mag;
                }
            }

            // Contrast boost (amplification) so that dominant voting trends stand out clearly
            // instead of staying bunched near the center
            $boostFactor = 1.85;

            $voterScores = [
                min(100.0, round(($sumProgRechts / $totalSubmissions) * 100 * $boostFactor, 1)),
                min(100.0, round(($sumConsRechts / $totalSubmissions) * 100 * $boostFactor, 1)),
                min(100.0, round(($sumConsLinks  / $totalSubmissions) * 100 * $boostFactor, 1)),
                min(100.0, round(($sumProgLinks  / $totalSubmissions) * 100 * $boostFactor, 1)),
            ];
        }

        // 2. Party positions on the exact same 4 quadrant axes
        $partiesRepo = new PartiesRepository();
        $parties = $partiesRepo->getPartyCoordinates();
        $partyRadar = [];

        foreach ($parties as $p) {
            $px = (float)$p['x'];
            $py = (float)$p['y'];
            $pMag = min(1.0, sqrt(($px * $px + $py * $py) / 2.0) * 1.35);

            $pPR = ($px >= 0 && $py >= 0) ? $pMag * 100 : 0.0;
            $pCR = ($px >= 0 && $py <= 0) ? $pMag * 100 : 0.0;
            $pCL = ($px <= 0 && $py <= 0) ? $pMag * 100 : 0.0;
            $pPL = ($px <= 0 && $py >= 0) ? $pMag * 100 : 0.0;

            $partyRadar[] = [
                'id' => (int)$p['id'],
                'name' => $p['name'],
                'short_name' => $p['short_name'],
                'x' => $px,
                'y' => $py,
                'scores' => [
                    min(100.0, round($pPR, 1)),
                    min(100.0, round($pCR, 1)),
                    min(100.0, round($pCL, 1)),
                    min(100.0, round($pPL, 1)),
                ],
            ];
        }

        return [
            'labels' => $labels,
            'voter_scores' => $voterScores,
            'parties' => $partyRadar,
        ];
    }

    /**
     * Resets all stored test submissions and answers.
     */
    public function resetSubmissions(): bool
    {
        $this->db->save("DELETE FROM stemwijzer_submission_answers");
        $this->db->save("DELETE FROM stemwijzer_submissions");
        return true;
    }

    /**
     * Detailed statement statistics (agree / neutral / disagree percentages).
     */
    public function getStatementStatistics(): array
    {
        $sql = "
            SELECT 
                s.id,
                s.text,
                s.sort_order,
                c.name AS category_name,
                a.name AS axis_name,
                COUNT(sa.id) AS total_answers,
                SUM(CASE WHEN sa.answer = 1 THEN 1 ELSE 0 END) AS agree_count,
                SUM(CASE WHEN sa.answer = 0 THEN 1 ELSE 0 END) AS neutral_count,
                SUM(CASE WHEN sa.answer = -1 THEN 1 ELSE 0 END) AS disagree_count
            FROM stemwijzer_statements s
            JOIN stemwijzer_categories c ON c.id = s.category_id
            JOIN stemwijzer_axes a ON a.id = s.axis_id
            LEFT JOIN stemwijzer_submission_answers sa ON sa.statement_id = s.id
            WHERE s.is_active = 1
            GROUP BY s.id, s.text, s.sort_order, c.name, a.name
            ORDER BY s.sort_order, s.id
        ";

        $rows = $this->db->read($sql);
        $result = [];

        foreach ($rows as $r) {
            $total = (int)$r['total_answers'];
            $agree = (int)$r['agree_count'];
            $neutral = (int)$r['neutral_count'];
            $disagree = (int)$r['disagree_count'];

            $result[] = [
                'id' => (int)$r['id'],
                'sort_order' => (int)($r['sort_order'] ?? 0),
                'text' => $r['text'],
                'category' => $r['category_name'],
                'axis' => $r['axis_name'],
                'total' => $total,
                'agree' => $agree,
                'neutral' => $neutral,
                'disagree' => $disagree,
                'agree_pct' => $total > 0 ? round(($agree / $total) * 100, 1) : 0.0,
                'neutral_pct' => $total > 0 ? round(($neutral / $total) * 100, 1) : 0.0,
                'disagree_pct' => $total > 0 ? round(($disagree / $total) * 100, 1) : 0.0,
            ];
        }

        return $result;
    }

    /**
     * Returns individual submission coordinates (for scatter plot / distribution).
     */
    public function getAllCoordinates(int $limit = 1000): array
    {
        $sql = "SELECT id, x_coordinate AS x, y_coordinate AS y, quadrant, created_at
                FROM stemwijzer_submissions
                ORDER BY id DESC
                LIMIT " . (int)$limit;

        $rows = $this->db->read($sql);
        return array_map(static fn($r) => [
            'id' => (int)$r['id'],
            'x' => (float)$r['x'],
            'y' => (float)$r['y'],
            'quadrant' => $r['quadrant'],
            'created_at' => $r['created_at'],
        ], $rows);
    }
}
