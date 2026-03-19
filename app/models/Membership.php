<?php

class Membership
{
    /* Activate a membership (used after successful payment) */
    public static function activate($conn, $userId, $planId)
    {
        // Fetch plan duration safely
        $stmt = $conn->prepare(
            "SELECT duration_days
             FROM membership_plans
             WHERE id = ?
             LIMIT 1"
        );
        $stmt->bind_param("i", $planId);
        $stmt->execute();
        $plan = $stmt->get_result()->fetch_assoc();

        if (!$plan) {
            return false;
        }

        $startDate = date('Y-m-d');
        $endDate   = date('Y-m-d', strtotime("+{$plan['duration_days']} days"));

        // Remove any existing memberships (VERY IMPORTANT)
        $stmt = $conn->prepare(
            "DELETE FROM user_memberships WHERE user_id = ?"
        );
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        // Insert new active membership
        $stmt = $conn->prepare(
            "INSERT INTO user_memberships
             (user_id, plan_id, start_date, end_date, status)
             VALUES (?, ?, ?, ?, 'active')"
        );
        $stmt->bind_param("iiss", $userId, $planId, $startDate, $endDate);

        return $stmt->execute();
    }

    /* Check if user has an active membership */
    public static function isActive($conn, $userId)
    {
        $stmt = $conn->prepare(
            "SELECT id
             FROM user_memberships
             WHERE user_id = ?
             AND status = 'active'
             AND end_date >= CURDATE()
             ORDER BY end_date DESC
             LIMIT 1"
        );
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result && $result->num_rows === 1;
    }

    /* Get current active membership */
    public static function current($conn, $userId)
    {
        $stmt = $conn->prepare(
            "SELECT um.*, mp.name, mp.duration_days
             FROM user_memberships um
             JOIN membership_plans mp ON mp.id = um.plan_id
             WHERE um.user_id = ?
             AND um.status = 'active'
             AND um.end_date >= CURDATE()
             ORDER BY um.end_date DESC
             LIMIT 1"
        );
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        return ($result && $result->num_rows === 1)
            ? $result->fetch_assoc()
            : null;
    }
}
