<?php
echo "<h1>成績評価プログラム</h1>";
// 学生の成績データ
$students = [
    ["name" => "田中太郎", "score" => 85],
    ["name" => "佐藤花子", "score" => 92],
    ["name" => "鈴木一郎", "score" => 78],
    ["name" => "高橋美咲", "score" => 65],
    ["name" => "伊藤健太", "score" => 58]
];

// 成績評価関数
function get_grade($score) {
    if ($score >= 90) {
        return ["grade" => "A", "status" => "優秀"];
    } elseif ($score >= 80) {
        return ["grade" => "B", "status" => "良好"];
    } elseif ($score >= 70) {
        return ["grade" => "C", "status" => "普通"];
    } elseif ($score >= 60) {
        return ["grade" => "D", "status" => "要努力"];
    } else {
        return ["grade" => "F", "status" => "不合格"];
    }
}

echo "<h2>【個別成績】</h2>";
foreach ($students as $student) {
    $name = $student["name"];
    $score = $student["score"];

    $result = get_grade($score);
    
    $student["grade"] = $result["grade"];
    $student["status"] = $result["status"];

    echo $name . ":" . $score . "点 - 評価: " . $student["grade"] . " (" . $student["status"] . ")<br>";
}

echo "<h2>【統計情報】</h2>";

$pass_count = 0;
$fail_count = 0;


foreach ($students as $student) {
    if ($student["score"] >= 60) {
        $pass_count++;
    } else {
        $fail_count++;
    }
}
echo "合格者数: " . $pass_count . "人<br>";
echo "不合格者数: " . $fail_count . "人<br>";
$total_score = 0;
foreach ($students as $student) {
    $total_score += $student["score"];
}
$average_score = $total_score / count($students);
echo "平均点: " . $average_score . "点<br>";
