<?php
require_once "config.php";

$defaultPassword = "password123";

$users = [
    ["System Administrator", "admin@eventpro.test", "08000000000", $defaultPassword, "admin"],
    ["Demo User", "user@eventpro.test", "08100000000", $defaultPassword, "user"],
];

$statement = $pdo->prepare(
    "INSERT INTO users (full_name, email, phone, password, role)
     VALUES (?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), phone = VALUES(phone), password = VALUES(password), role = VALUES(role)"
);

foreach ($users as $user) {
    $statement->execute($user);
}

$services = [
    ["Catering Service", "Food", "Food and refreshment service.", 150000.00],
    ["Decoration Service", "Design", "Stage and venue decoration.", 120000.00],
    ["Photography Service", "Media", "Photo and video event coverage.", 100000.00],
    ["Venue Setup", "Logistics", "Seating, stage, tent, and venue layout setup.", 85000.00],
    ["Sound System", "Audio", "Speakers, microphones, mixer, and sound support.", 95000.00],
    ["Ushering Service", "Protocol", "Guest reception, ushering, and event flow support.", 70000.00],
];

$findService = $pdo->prepare("SELECT id FROM services WHERE name = ? LIMIT 1");
$insertService = $pdo->prepare("INSERT INTO services (name, category, description, price) VALUES (?, ?, ?, ?)");
$updateService = $pdo->prepare("UPDATE services SET category = ?, description = ?, price = ? WHERE id = ?");

foreach ($services as $service) {
    $findService->execute([$service[0]]);
    $serviceId = $findService->fetchColumn();

    if ($serviceId) {
        $updateService->execute([$service[1], $service[2], $service[3], $serviceId]);
    } else {
        $insertService->execute($service);
    }
}

$bookingStatement = $pdo->prepare(
    "INSERT INTO bookings (user_id, event_id, service_id, event_date, location, guest_count, total_amount, status, notes)
     SELECT u.id, e.id, s.id, ?, ?, ?, ?, ?, ?
     FROM users u, events e, services s
     WHERE u.email = ? AND e.title = ? AND s.name = ?
     AND NOT EXISTS (SELECT 1 FROM bookings WHERE notes = ?)
     LIMIT 1"
);

$bookingStatement->execute([
    "2026-06-12",
    "Lagos",
    250,
    450000.00,
    "pending",
    "Wedding decoration and catering request",
    "user@eventpro.test",
    "Classic Wedding Package",
    "Decoration Service",
    "Wedding decoration and catering request",
]);

echo "Demo users, services, and sample booking created successfully. Password for both accounts: password123";
?>
