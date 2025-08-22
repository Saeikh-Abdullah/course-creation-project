<?php
function createGroups($courseId, $students) {
    $groups = [];
    $groupSize = 5;  // Define the size of each group (can adjust)

    // Sort students by CGPA in descending order
    usort($students, function($a, $b) {
        return $b['cgpa'] <=> $a['cgpa'];
    });

    // Divide the students into groups
    $groupCount = 0;
    $groupLeader = null;
    foreach ($students as $student) {
        if ($groupCount % $groupSize === 0) {
            // Assign the highest CGPA student as leader
            $groupLeader = $student['student_id'];
            $groups[] = ['leader' => $groupLeader, 'members' => []];
        }

        // Assign the student to the current group
        $groups[count($groups) - 1]['members'][] = $student['student_id'];
        $groupCount++;
    }

    // Save groups in the database
    foreach ($groups as $group) {
        $groupMembers = implode(",", $group['members']);  // Convert array to comma-separated string
        $query = "INSERT INTO groups (course_id, leader, members) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("iis", $courseId, $group['leader'], $groupMembers);
        $stmt->execute();
    }

    return $groups;
}

// Example usage after fetching students from the course
$query = "SELECT student_user_id AS student_id, cgpa FROM course_enrollments WHERE course_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $courseId);
$stmt->execute();
$result = $stmt->get_result();

$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;  // Store student info
}

$groups = createGroups($courseId, $students);

// Display groups (for debugging)
foreach ($groups as $group) {
    echo "Group Leader: " . $group['leader'] . "<br>";
    echo "Members: " . implode(", ", $group['members']) . "<br><br>";
}
?>
