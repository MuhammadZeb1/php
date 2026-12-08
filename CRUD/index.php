<?php

include_once './config.php';

$sql_query = "SELECT * FROM `data` WHERE 1";
$result = mysqli_query($connection, $sql_query);

// echo $result;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>
<body>

<div class = "container mx-auto m-8">

<h1 class="text-2xl font-bold  text-center text-blue-500">crud in php</h1>
</div>

<div class="container mx-auto flex justify-end m-8 ">
    <a href="./create.php" class="bg-blue-500 hover:bg-blue-700 mr-[100px] text-white font-bold py-2 px-4 rounded">Add Data</a>

</div>
    <div
  role="region"
  aria-label="Scrollable table"
  tabindex="0"
  class="overflow-x-auto rounded border border-gray-300 shadow-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-900 dark:border-gray-600 dark:focus-visible:outline-gray-50"
>
  <table class="min-w-full divide-y-2 divide-gray-200 dark:divide-gray-700">
    <thead class="ltr:text-left rtl:text-right">
      <tr class="*:font-medium *:text-gray-900 ">
        <th class="px-3 py-2 whitespace-nowrap">Name</th>
        <th class="px-3 py-2 whitespace-nowrap">age </th>
        <th class="px-3 py-2 whitespace-nowrap">Action</th>

      </tr>
    </thead>

    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
     <?php
     if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $name = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
            $age = (int) $row['age'];
            echo "<tr class='*:text-gray-900 '>";
            echo "<td class='px-3 py-2 whitespace-nowrap'>{$name}</td>";
            echo "<td class='px-3 py-2 whitespace-nowrap'>{$age}</td>";
            echo "<td class='px-3 py-2 whitespace-nowrap'>
                    <a href='./update.php?id={$row['id']}' class='text-blue-500 hover:text-blue-700'>Edit</a>
                    <a href='./delete.php?id={$row['id']}' class='text-red-500 hover:text-red-700 ml-2'>Delete</a>
                  </td>";
            echo "</tr>";
        }
     }
     ?>
      <tr class="*:text-gray-900 ">
       
    </tbody>
  </table>
</div>
    
</body>
</html>

