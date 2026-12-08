<?php
require "header.php";

// Search values come from the URL so the page links keep the search
$title    = isset($_GET['title']) ? trim($_GET['title']) : "";
$author   = isset($_GET['author']) ? trim($_GET['author']) : "";
$category = isset($_GET['category']) ? trim($_GET['category']) : "";
$page     = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Categories for the dropdown (from the database)
$cats = $conn->query("SELECT CategoryID, CategoryDescription FROM Categories ORDER BY CategoryDescription");
?>

<h2>Search for a Book</h2>

<form method="get">
    <p>Title:</p>
    <input type="text" name="title" value="<?php echo htmlentities($title); ?>">

    <p>Author:</p>
    <input type="text" name="author" value="<?php echo htmlentities($author); ?>">

    <p>Category:</p>
    <select name="category">
        <option value="">-- All categories --</option>
        <?php
        while ($c = $cats->fetch_assoc()) {
            $sel = ($category == $c['CategoryID']) ? "selected" : "";
            echo "<option value='" . htmlentities($c['CategoryID']) . "' $sel>" .
                 htmlentities($c['CategoryDescription']) . "</option>";
        }
        ?>
    </select>

    <p><input type="submit" value="Search"></p>
</form>

<?php
// Build the WHERE part (partial matches use LIKE)
$t = $conn->real_escape_string($title);
$a = $conn->real_escape_string($author);
$c = $conn->real_escape_string($category);

$where = "WHERE BookTitle LIKE '%$t%' AND Author LIKE '%$a%'";
if ($category != "") {
    $where .= " AND Books.CategoryID='$c'";
}

// Count results so we know how many pages there are
$result = $conn->query("SELECT COUNT(*) AS total FROM Books $where");
$total = $result->fetch_assoc()['total'];
$pages = ceil($total / $per_page);
if ($page > $pages && $pages > 0) $page = $pages;
$offset = ($page - 1) * $per_page;

// Get only one page of results (5 rows)
$sql = "SELECT Books.ISBN, BookTitle, Author, Edition, Year, Reserved, CategoryDescription
        FROM Books
        LEFT JOIN Categories ON Books.CategoryID = Categories.CategoryID
        $where
        ORDER BY BookTitle
        LIMIT $per_page OFFSET $offset";

$result = $conn->query($sql);

if (!$result) {
    echo "<p class='error'>Search failed: " . htmlentities($conn->error) . "</p>";
} elseif ($result->num_rows == 0) {
    echo "<p>No books found.</p>";
} else {

    echo "<p>$total book(s) found.</p>";

    echo "<table>";
    echo "<tr><th>ISBN</th><th>Title</th><th>Author</th><th>Edition</th>
          <th>Year</th><th>Category</th><th>Reserve</th></tr>";

    while ($row = $result->fetch_assoc()) {

        echo "<tr>";
        echo "<td>" . htmlentities($row['ISBN']) . "</td>";
        echo "<td>" . htmlentities($row['BookTitle']) . "</td>";
        echo "<td>" . htmlentities($row['Author']) . "</td>";
        echo "<td>" . htmlentities($row['Edition']) . "</td>";
        echo "<td>" . htmlentities($row['Year']) . "</td>";
        echo "<td>" . htmlentities($row['CategoryDescription']) . "</td>";
        echo "<td>";

        if ($row['Reserved'] == 'N') {
            echo '<form method="post" action="reserve.php">';
            echo '<input type="hidden" name="isbn" value="' . htmlentities($row['ISBN']) . '">';
            echo '<input type="submit" value="Reserve">';
            echo '</form>';
        } else {
            echo "Reserved";
        }

        echo "</td></tr>";
    }

    echo "</table>";

    // Page links
    echo "<p class='pages'>Page: ";
    for ($i = 1; $i <= $pages; $i++) {
        $link = "search.php?" . http_build_query(array(
            'title' => $title, 'author' => $author,
            'category' => $category, 'page' => $i));
        if ($i == $page) {
            echo "<b>$i</b> ";
        } else {
            echo "<a href='" . htmlentities($link) . "'>$i</a> ";
        }
    }
    echo "</p>";
}

require "footer.php";
?>
