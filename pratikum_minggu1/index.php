<?php
function merge(&$nums1, $m, $nums2, $n) {
    $i = $m - 1;
    $j = $n - 1;
    $k = $m + $n - 1;

    while ($i >= 0 && $j >= 0) {
        if ($nums1[$i] > $nums2[$j]) {
            $nums1[$k] = $nums1[$i];
            $i--;
        } else {
            $nums1[$k] = $nums2[$j];
            $j--;
        }
        $k--;
    }

    while ($j >= 0) {
        $nums1[$k] = $nums2[$j];
        $j--;
        $k--;
    }
}

// Example 1
$nums1 = [1,2,3,0,0,0];
$m = 3;
$nums2 = [2,5,6];
$n = 3;

merge($nums1, $m, $nums2, $n);
echo "Example 1:<br>";
echo "nums1 = [1, 2, 3, 0, 0, 0]<br>";
echo "nums2 = [2, 5, 6]<br>";
echo "output: [" . implode(", ", $nums1) . "]<br><br>";

// Example 2
$nums1 = [1];
$m = 1;
$nums2 = [];
$n = 0;

merge($nums1, $m, $nums2, $n);
echo "Example 2:<br>";
echo "nums1 = [1]<br>";
echo "nums2 = []<br>";
echo "output: [" . implode(", ", $nums1) . "]<br><br>";

// Example 3
$nums1 = [0];
$m = 0;
$nums2 = [1];
$n = 1;

merge($nums1, $m, $nums2, $n);
echo "Example 3:<br>";
echo "nums1 = [0]<br>";
echo "nums2 = [1]<br>";
echo "output: [" . implode(", ", $nums1) . "]<br><br>";
?>
