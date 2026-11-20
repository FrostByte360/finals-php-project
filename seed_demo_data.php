
<?php

require_once __DIR__ . "/db.php";

header("Content-Type: text/plain; charset=UTF-8");

// ========================================
// LOCAL DEVELOPMENT SAFEGUARD
// ========================================

$allowedAddresses = ["127.0.0.1", "::1"];

if (
    PHP_SAPI !== "cli" &&
    !in_array($_SERVER["REMOTE_ADDR"] ?? "", $allowedAddresses, true)
) {
    http_response_code(403);
    exit("This seeder can only run locally.");
}

// ========================================
// DEMO ACCOUNT PASSWORD
// ========================================

$demoPassword = "DemoPass123!";
$passwordHash = password_hash($demoPassword, PASSWORD_DEFAULT);

// ========================================
// LANDLORDS AND PROPERTIES
// ========================================

$landlords = [
    [
        "name" => "Alexander Reyes",
        "birthdate" => "1985-04-12",
        "contact" => "0900-000-0001",
        "email" => "alexander.reyes@example.test",
        "property" => "Reyes Comfort Homes",
        "location" => "Zone 1, Talisay City, Negros Occidental, Philippines",
        "description" => "A comfortable boarding house with affordable rooms and convenient amenities.",
    ],
    [
        "name" => "Samantha Cruz",
        "birthdate" => "1988-09-23",
        "contact" => "0900-000-0002",
        "email" => "samantha.cruz@example.test",
        "property" => "Sunrise Boarding House",
        "location" => "Zone 2, Talisay City, Negros Occidental, Philippines",
        "description" => "A welcoming residence offering shared and private accommodation.",
    ],
    [
        "name" => "Gabriel Mendoza",
        "birthdate" => "1982-02-15",
        "contact" => "0900-000-0003",
        "email" => "gabriel.mendoza@example.test",
        "property" => "Mendoza Student Lodge",
        "location" => "Zone 3, Talisay City, Negros Occidental, Philippines",
        "description" => "Student-friendly accommodation with spacious common areas.",
    ],
    [
        "name" => "Isabella Torres",
        "birthdate" => "1990-06-08",
        "contact" => "0900-000-0004",
        "email" => "isabella.torres@example.test",
        "property" => "Blue Haven Residence",
        "location" => "Zone 4, Talisay City, Negros Occidental, Philippines",
        "description" => "A quiet residence designed for students and working individuals.",
    ],
    [
        "name" => "Nathaniel Garcia",
        "birthdate" => "1986-11-19",
        "contact" => "0900-000-0005",
        "email" => "nathaniel.garcia@example.test",
        "property" => "Garcia Budget Rooms",
        "location" => "Zone 5, Talisay City, Negros Occidental, Philippines",
        "description" => "Budget-friendly rooms with flexible accommodation options.",
    ],
    [
        "name" => "Camille Flores",
        "birthdate" => "1989-03-27",
        "contact" => "0900-000-0006",
        "email" => "camille.flores@example.test",
        "property" => "Evergreen Boarding House",
        "location" => "Zone 6, Talisay City, Negros Occidental, Philippines",
        "description" => "A peaceful boarding house with comfortable shared facilities.",
    ],
    [
        "name" => "Daniel Villanueva",
        "birthdate" => "1984-07-14",
        "contact" => "0900-000-0007",
        "email" => "daniel.villanueva@example.test",
        "property" => "The Corner Residence",
        "location" => "Zone 7, Talisay City, Negros Occidental, Philippines",
        "description" => "Convenient accommodation with several room options.",
    ],
    [
        "name" => "Patricia Ramos",
        "birthdate" => "1991-12-05",
        "contact" => "0900-000-0008",
        "email" => "patricia.ramos@example.test",
        "property" => "Ramos Family Boarding House",
        "location" => "Zone 8, Talisay City, Negros Occidental, Philippines",
        "description" => "A family-managed boarding house offering affordable rooms.",
    ],
];

// ========================================
// BOARDERS
// ========================================

$boarders = [
    ["Johnathan Smith", "2003-01-12", "0910-000-0001", "johnathan.smith@example.test"],
    ["Emily Johnson", "2002-05-19", "0910-000-0002", "emily.johnson@example.test"],
    ["Michael Brown", "2001-08-23", "0910-000-0003", "michael.brown@example.test"],
    ["Olivia Davis", "2004-03-14", "0910-000-0004", "olivia.davis@example.test"],
    ["William Wilson", "2002-11-07", "0910-000-0005", "william.wilson@example.test"],
    ["Sophia Martinez", "2003-06-21", "0910-000-0006", "sophia.martinez@example.test"],
    ["James Anderson", "2001-09-30", "0910-000-0007", "james.anderson@example.test"],
    ["Ava Thomas", "2004-02-18", "0910-000-0008", "ava.thomas@example.test"],
    ["Benjamin Taylor", "2002-12-11", "0910-000-0009", "benjamin.taylor@example.test"],
    ["Mia Moore", "2003-04-25", "0910-000-0010", "mia.moore@example.test"],
    ["Lucas Jackson", "2001-07-16", "0910-000-0011", "lucas.jackson@example.test"],
    ["Charlotte White", "2004-10-09", "0910-000-0012", "charlotte.white@example.test"],
    ["Henry Harris", "2002-02-28", "0910-000-0013", "henry.harris@example.test"],
    ["Amelia Martin", "2003-08-05", "0910-000-0014", "amelia.martin@example.test"],
    ["Alexander Thompson", "2001-05-13", "0910-000-0015", "alexander.thompson@example.test"],
    ["Harper Garcia", "2004-01-22", "0910-000-0016", "harper.garcia@example.test"],
    ["Daniel Clark", "2002-09-17", "0910-000-0017", "daniel.clark@example.test"],
    ["Evelyn Lewis", "2003-12-03", "0910-000-0018", "evelyn.lewis@example.test"],
    ["Matthew Robinson", "2001-04-08", "0910-000-0019", "matthew.robinson@example.test"],
    ["Abigail Walker", "2004-07-26", "0910-000-0020", "abigail.walker@example.test"],
];

// ========================================
// ROOM DEFINITIONS
// Three rooms per property
// ========================================

$roomDefinitions = [
    [
        ["101", "Single Room", 1, 4500],
        ["102", "Shared Room", 2, 3000],
        ["103", "Dormitory", 4, 2200],
    ],
    [
        ["101", "Shared Room", 2, 3200],
        ["102", "Single Room", 1, 4800],
        ["103", "Dormitory", 4, 2400],
    ],
    [
        ["101", "Dormitory", 4, 2500],
        ["102", "Shared Room", 2, 3500],
        ["103", "Single Room", 1, 5000],
    ],
    [
        ["101", "Single Room", 1, 4200],
        ["102", "Shared Room", 2, 2800],
        ["103", "Dormitory", 4, 2100],
    ],
    [
        ["101", "Shared Room", 2, 3100],
        ["102", "Dormitory", 4, 2300],
        ["103", "Single Room", 1, 4600],
    ],
    [
        ["101", "Dormitory", 4, 2000],
        ["102", "Shared Room", 2, 2900],
        ["103", "Single Room", 1, 4400],
    ],
    [
        ["101", "Single Room", 1, 4700],
        ["102", "Shared Room", 2, 3300],
        ["103", "Dormitory", 4, 2250],
    ],
    [
        ["101", "Shared Room", 2, 3000],
        ["102", "Dormitory", 4, 2150],
        ["103", "Single Room", 1, 4900],
    ],
];

// ========================================
// ROOM ASSIGNMENTS
// [property index, room index, boarder index]
// ========================================

$assignments = [
    [0, 0, 0],
    [0, 1, 1],

    [1, 0, 2],
    [1, 0, 3],

    [2, 0, 4],
    [2, 0, 5],
    [2, 0, 6],

    [3, 0, 7],

    [4, 0, 8],
    [4, 0, 9],

    [5, 0, 10],
    [5, 0, 11],
];

// ========================================
// FAVORITES
// [boarder index, property index]
// ========================================

$favoritePairs = [
    [0, 1],
    [0, 2],
    [1, 0],
    [1, 3],
    [2, 1],
    [3, 2],
    [4, 0],
    [5, 4],
    [6, 2],
    [7, 5],
    [8, 3],
    [9, 6],
    [10, 7],
    [11, 0],
    [12, 4],
];

// ========================================
// CONVERSATIONS
// [property index, boarder index]
// ========================================

$conversationPairs = [
    [0, 0],
    [1, 1],
    [2, 2],
    [3, 3],
    [4, 4],
    [5, 5],
    [6, 6],
    [7, 7],
];

// ========================================
// SEED DATABASE
// ========================================

try {

    // Prevent accidental duplicate seeding.

    $tables = [
        "accounts",
        "properties",
        "rooms",
        "room_assignments",
        "favorites",
        "conversations",
        "messages",
        "property_images"
    ];

    foreach ($tables as $table) {
        $count = (int) $pdo
            ->query("SELECT COUNT(*) FROM `$table`")
            ->fetchColumn();

        if ($count > 0) {
            exit(
                "Seeding cancelled. Table '$table' already contains records.\n" .
                "No records were inserted."
            );
        }
    }

    $pdo->beginTransaction();

    // ------------------------------------
    // INSERT ACCOUNTS
    // ------------------------------------

    $accountStatement = $pdo->prepare("
        INSERT INTO accounts
        (
            account_type,
            full_name,
            birthdate,
            contact_number,
            email,
            password_hash
        )
        VALUES
        (
            :account_type,
            :full_name,
            :birthdate,
            :contact_number,
            :email,
            :password_hash
        )
    ");

    $landlordIds = [];
    $boarderIds = [];

    foreach ($landlords as $landlord) {

        $accountStatement->execute([
            ":account_type" => "landlord",
            ":full_name" => $landlord["name"],
            ":birthdate" => $landlord["birthdate"],
            ":contact_number" => $landlord["contact"],
            ":email" => $landlord["email"],
            ":password_hash" => $passwordHash
        ]);

        $landlordIds[] = (int) $pdo->lastInsertId();
    }

    foreach ($boarders as $boarder) {

        $accountStatement->execute([
            ":account_type" => "boarder",
            ":full_name" => $boarder[0],
            ":birthdate" => $boarder[1],
            ":contact_number" => $boarder[2],
            ":email" => $boarder[3],
            ":password_hash" => $passwordHash
        ]);

        $boarderIds[] = (int) $pdo->lastInsertId();
    }

    // ------------------------------------
    // INSERT PROPERTIES
    // ------------------------------------

    $propertyStatement = $pdo->prepare("
        INSERT INTO properties
        (
            landlord_id,
            property_name,
            property_location,
            property_description,
            mayor_permit,
            business_permit
        )
        VALUES
        (
            :landlord_id,
            :property_name,
            :property_location,
            :property_description,
            :mayor_permit,
            :business_permit
        )
    ");

    $propertyIds = [];

    foreach ($landlords as $index => $landlord) {

        $propertyStatement->execute([
            ":landlord_id" => $landlordIds[$index],
            ":property_name" => $landlord["property"],
            ":property_location" => $landlord["location"],
            ":property_description" => $landlord["description"],
            ":mayor_permit" => "DEMO-MP-" . str_pad($index + 1, 3, "0", STR_PAD_LEFT),
            ":business_permit" => "DEMO-BP-" . str_pad($index + 1, 3, "0", STR_PAD_LEFT)
        ]);

        $propertyIds[] = (int) $pdo->lastInsertId();
    }

    // ------------------------------------
    // INSERT ROOMS
    // ------------------------------------

    $roomStatement = $pdo->prepare("
        INSERT INTO rooms
        (
            property_id,
            room_number,
            room_type,
            max_capacity,
            monthly_rent
        )
        VALUES
        (
            :property_id,
            :room_number,
            :room_type,
            :max_capacity,
            :monthly_rent
        )
    ");

    $roomIds = [];

    foreach ($roomDefinitions as $propertyIndex => $rooms) {

        $roomIds[$propertyIndex] = [];

        foreach ($rooms as $room) {

            $roomStatement->execute([
                ":property_id" => $propertyIds[$propertyIndex],
                ":room_number" => $room[0],
                ":room_type" => $room[1],
                ":max_capacity" => $room[2],
                ":monthly_rent" => $room[3]
            ]);

            $roomIds[$propertyIndex][] = (int) $pdo->lastInsertId();
        }
    }

    // ------------------------------------
    // INSERT ROOM ASSIGNMENTS
    // ------------------------------------

    $assignmentStatement = $pdo->prepare("
        INSERT INTO room_assignments
        (room_id, boarder_id)
        VALUES (:room_id, :boarder_id)
    ");

    foreach ($assignments as $assignment) {

        [$propertyIndex, $roomIndex, $boarderIndex] = $assignment;

        $assignmentStatement->execute([
            ":room_id" => $roomIds[$propertyIndex][$roomIndex],
            ":boarder_id" => $boarderIds[$boarderIndex]
        ]);
    }

    // ------------------------------------
    // INSERT FAVORITES
    // ------------------------------------

    $favoriteStatement = $pdo->prepare("
        INSERT INTO favorites
        (boarder_id, property_id)
        VALUES (:boarder_id, :property_id)
    ");

    foreach ($favoritePairs as $favorite) {

        [$boarderIndex, $propertyIndex] = $favorite;

        $favoriteStatement->execute([
            ":boarder_id" => $boarderIds[$boarderIndex],
            ":property_id" => $propertyIds[$propertyIndex]
        ]);
    }

    // ------------------------------------
    // INSERT CONVERSATIONS
    // ------------------------------------

    $conversationStatement = $pdo->prepare("
        INSERT INTO conversations
        (property_id, boarder_id)
        VALUES (:property_id, :boarder_id)
    ");

    $conversationIds = [];

    foreach ($conversationPairs as $pair) {

        [$propertyIndex, $boarderIndex] = $pair;

        $conversationStatement->execute([
            ":property_id" => $propertyIds[$propertyIndex],
            ":boarder_id" => $boarderIds[$boarderIndex]
        ]);

        $conversationIds[] = (int) $pdo->lastInsertId();
    }

    // ------------------------------------
    // INSERT MESSAGES
    // ------------------------------------

    $messageStatement = $pdo->prepare("
        INSERT INTO messages
        (
            conversation_id,
            sender_id,
            message_content
        )
        VALUES
        (
            :conversation_id,
            :sender_id,
            :message_content
        )
    ");

    $demoMessages = [
        [
            "Hello! I am interested in your available rooms. Could you provide more information?",
            "Hello! Thank you for your interest. We currently have accommodation options available."
        ],
        [
            "Good day! May I ask about your monthly rental rates?",
            "Good day! Our rates depend on the room type and capacity. Feel free to check our listing."
        ],
        [
            "Are your rooms suitable for students?",
            "Yes! We welcome students and offer several room arrangements."
        ],
        [
            "Do you have any available shared rooms?",
            "Yes, we have shared accommodation available. Let me know if you would like further details."
        ],
        [
            "I would like to know more about your boarding house.",
            "Of course! We would be happy to answer your questions."
        ],
        [
            "Can I inquire about your room capacity?",
            "Certainly! We have rooms with different capacities depending on your needs."
        ],
        [
            "Hello! Is your property still accepting inquiries?",
            "Yes! Thank you for reaching out. We are happy to assist."
        ],
        [
            "May I ask about the amenities available?",
            "Hello! Please let me know which amenities you would like to ask about."
        ],
    ];

    foreach ($conversationPairs as $index => $pair) {

        [$propertyIndex, $boarderIndex] = $pair;

        // Boarder's message.

        $messageStatement->execute([
            ":conversation_id" => $conversationIds[$index],
            ":sender_id" => $boarderIds[$boarderIndex],
            ":message_content" => $demoMessages[$index][0]
        ]);

        // Landlord's reply.

        $messageStatement->execute([
            ":conversation_id" => $conversationIds[$index],
            ":sender_id" => $landlordIds[$propertyIndex],
            ":message_content" => $demoMessages[$index][1]
        ]);
    }

    // ------------------------------------
    // COMMIT TRANSACTION
    // ------------------------------------

    $pdo->commit();

    echo "========================================\n";
    echo "TALISAY BHIS - SEEDING SUCCESSFUL\n";
    echo "========================================\n\n";

    echo "Landlords:       " . count($landlordIds) . "\n";
    echo "Boarders:        " . count($boarderIds) . "\n";
    echo "Properties:      " . count($propertyIds) . "\n";
    echo "Rooms:           24\n";
    echo "Assignments:     " . count($assignments) . "\n";
    echo "Favorites:       " . count($favoritePairs) . "\n";
    echo "Conversations:   " . count($conversationIds) . "\n";
    echo "Messages:        " . (count($conversationIds) * 2) . "\n";

    echo "\nShared password: " . $demoPassword . "\n";

    echo "\nAll records were inserted successfully.";

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log("BHIS seeder error: " . $e->getMessage());

    http_response_code(500);

    echo "SEEDING FAILED.\n";
    echo "The database transaction was rolled back.\n";
    echo "Check your PHP error log for details.\n";
}

?>
