<?php
// بيانات الطلاب (Associative Array)
$students = [
    ["name" => "Doaa", "grade" => 88, "age" => 20],
    ["name" => "Hala", "grade" => 91, "age" => 21],
    ["name" => "Ahmed", "grade" => 76, "age" => 19],
    ["name" => "Raghad", "grade" => 63, "age" => 22],
    ["name" => "Reem", "grade" => 54, "age" => 20]
];

// دالة تحديد الحالة حسب العلامة
function calculateStatus($grade) {
    if ($grade >= 90) {
        return "ممتاز";
    } elseif ($grade >= 80) {
        return "جيد جدا";
    } elseif ($grade >= 70) {
        return "جيد";
    } elseif ($grade >= 60) {
        return "مقبول";
    } else {
        return "راسب";
    }
}

// حساب الإحصائيات
$highest = $students[0]["grade"];
$lowest = $students[0]["grade"];
$total = 0;
$successCount = 0;

foreach ($students as $stu) {
    $g = $stu["grade"];

    if ($g > $highest) {
        $highest = $g;
    }

    if ($g < $lowest) {
        $lowest = $g;
    }

    $total += $g;

    if ($g >= 60) {
        $successCount++;
    }
}

$average = $total / count($students);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Students Report</title>
</head>
<body>

<h2>Students Grades Table</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Student Name</th>
        <th>Grade</th>
        <th>Age</th>
        <th>Status</th>
    </tr>

    <?php foreach ($students as $stu): ?>
        <tr>
            <td><?php echo $stu["name"]; ?></td>
            <td><?php echo $stu["grade"]; ?></td>
            <td><?php echo $stu["age"]; ?></td>
            <td><?php echo calculateStatus($stu["grade"]); ?></td>
        </tr>
    <?php endforeach; ?>

</table>

<h3>Statistics</h3>

<ul>
    <li>Highest Grade: <?php echo $highest; ?></li>
    <li>Lowest Grade: <?php echo $lowest; ?></li>
    <li>Average Grade: <?php echo number_format($average, 2); ?></li>
    <li>Number of Passed Students: <?php echo $successCount; ?></li>
</ul>

</body>
</html>