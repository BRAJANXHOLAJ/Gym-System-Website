<?php

class BMI
{
    public static function calculate($heightCm, $weightKg)
    {
        $heightM = $heightCm / 100;
        return round($weightKg / ($heightM * $heightM), 2);
    }

    public static function category($bmi)
    {
        if ($bmi < 18.5) {
            return 'Underweight';
        } elseif ($bmi < 25) {
            return 'Normal';
        } elseif ($bmi < 30) {
            return 'Overweight';
        }
        return 'Obese';
    }

    public static function store($conn, $userId, $heightCm, $weightKg)
    {
        $bmi = self::calculate($heightCm, $weightKg);
        $category = self::category($bmi);

        $stmt = $conn->prepare("
            INSERT INTO bmi_records 
            (user_id, height_cm, weight_kg, bmi, category, recorded_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");

        if (!$stmt) {
            die("SQL ERROR (store): " . $conn->error);
        }

        $stmt->bind_param(
            "iidss",
            $userId,
            $heightCm,
            $weightKg,
            $bmi,
            $category
        );

        $stmt->execute();
        $stmt->close();

        return $bmi;
    }

    public static function latest($conn, $userId)
    {
        $stmt = $conn->prepare("
            SELECT bmi, category, weight_kg, recorded_at
            FROM bmi_records
            WHERE user_id = ?
            ORDER BY recorded_at DESC
            LIMIT 1
        ");

        if (!$stmt) {
            die("SQL ERROR (latest): " . $conn->error);
        }

        $stmt->bind_param("i", $userId);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->num_rows === 1 ? $result->fetch_assoc() : null;
    }

    public static function history($conn, $userId, $limit = 10)
    {
        $stmt = $conn->prepare("
            SELECT bmi, category, weight_kg, recorded_at
            FROM bmi_records
            WHERE user_id = ?
            ORDER BY recorded_at DESC
            LIMIT ?
        ");

        if (!$stmt) {
            die("SQL ERROR (history): " . $conn->error);
        }

        $stmt->bind_param("ii", $userId, $limit);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
