<?php
$conn = mysqli_connect("localhost", "root", "", "library_db");
if (!$conn) {
    die("Database connection failed");
}

/* ================= BOOK ACTIONS (MUST BE BEFORE HTML) ================= */


if (isset($_POST['update_book'])) {
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    $name = mysqli_real_escape_string($conn, $_POST['book_name']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $edition = mysqli_real_escape_string($conn, $_POST['edition']);

    mysqli_query($conn, "
        UPDATE books 
        SET book_name='$name',
            author='$author',
            edition='$edition'
        WHERE isbn='$isbn'
          AND status='available'
    ");

    header("Location: dashboard.php?page=books");
    exit;
}

if (isset($_POST['delete_book'])) {
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);

   mysqli_query($conn, "
UPDATE books 
SET status='dropped', dropped_date=CURDATE()
WHERE isbn='$isbn'
LIMIT 1
");

   header("Location: dashboard.php?page=books");
      exit;
}

// ================= PAY FINE ACTION =================
if (isset($_POST['pay_fine'])) {
    $id = (int)$_POST['borrow_id'];

    mysqli_query($conn, "
        UPDATE borrow 
        SET fine_paid = 1
        WHERE borrow_id = $id
    ");

    header("Location: dashboard.php?page=due");
    exit;
}

$page = $_GET['page'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>Library</h2>
        <a href="dashboard.php?page=add_book">➕ Add Book</a>
        <a href="dashboard.php?page=books">📚 View Books</a>
        <a href="dashboard.php?page=borrow">📖 Borrow Book</a>
        <a href="dashboard.php?page=return">🔁 Return Book</a>
        <a href="dashboard.php?page=due">⏰ Due & Fine</a>
        <a href="dashboard.php?page=dropped">🙈 Dropped Books</a>
        <a href="logout.php" class="logout" onclick="return confirmLogout();">🚪 Logout</a>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <?php if ($page == ''): ?>
            <div class="card">
                <h2>Welcome</h2>
                <p>Select an option from the left menu.</p>
            </div>
        <?php endif; ?>




        <!-- ================= ADD BOOK ================= -->
        <?php if ($page == "add_book"): ?>

            <?php
            if (isset($_POST['add_book'])) {

                $book_name = mysqli_real_escape_string($conn, $_POST['book_name']);
                $author    = mysqli_real_escape_string($conn, $_POST['author']);
                $edition   = mysqli_real_escape_string($conn, $_POST['edition']);
                $quantity  = (int)$_POST['quantity'];

                // Serial prefix: PYTH-2-
                $prefix = strtoupper(substr($book_name, 0, 4)) . "-" . $edition . "-";

                // Get last serial number
                $last = mysqli_fetch_assoc(mysqli_query(
                    $conn,
                    "SELECT serial_no FROM books 
                     WHERE serial_no LIKE '$prefix%' 
                     ORDER BY serial_no DESC 
                     LIMIT 1"
                ));

                $start = 1;
                if ($last) {
                    $num = (int)substr($last['serial_no'], -4);
                    $start = $num + 1;
                }

                // Insert books based on quantity
                for ($i = 0; $i < $quantity; $i++) {
                    $serial_no = $prefix . str_pad($start + $i, 4, "0", STR_PAD_LEFT);
                    $isbn = rand(1000000000, 9999999999);

                    mysqli_query($conn, "
                        INSERT INTO books 
                        (serial_no, book_name, author, edition, isbn, status)
                        VALUES 
                        ('$serial_no', '$book_name', '$author', '$edition', '$isbn', 'available')
                    ");
                }

                echo "<p class='success'>Books added successfully</p>";
            }
            ?>

            <div class="card">
                <h2>Add Book</h2>
                <form method="post">
                    <input type="text" name="book_name" placeholder="Book Name" required>
                    <input type="text" name="author" placeholder="Author" required>
                    <input type="text" name="edition" placeholder="Edition" required>
                    <input type="number" name="quantity" placeholder="Quantity" required>
                    <button name="add_book">Add Book</button>
                </form>
            </div>

        <?php endif; ?>




 <!-- ================= VIEW BOOKS ================= -->

<?php if ($page == 'books'): ?>
<?php
$search = $_GET['search'] ?? '';
$filter = $_GET['filter'] ?? '';
$page_no = $_GET['p'] ?? 1;
$limit = 10;
$offset = ($page_no - 1) * $limit;

$where = "WHERE status != 'dropped'";

if ($search !== '') {
    $s = mysqli_real_escape_string($conn, $search);

    if ($filter === 'author') {
        $where .= " AND author LIKE '%$s%'";
    } elseif ($filter === 'book') {
        $where .= " AND book_name LIKE '%$s%'";
    } elseif ($filter === 'isbn') {
        $where .= " AND isbn LIKE '%$s%'";
    } elseif ($filter === 'status') {
        $where .= " AND status LIKE '%$s%'";
    } else {
        $where .= " AND (
            book_name LIKE '%$s%' OR
            author LIKE '%$s%' OR
            isbn LIKE '%$s%' OR
            status LIKE '%$s%'
        )";
    }
}

$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM books $where"))['total'];
$res = mysqli_query($conn, "SELECT * FROM books $where ORDER BY book_id DESC LIMIT $limit OFFSET $offset");
$summary = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT 
SUM(CASE WHEN status!='dropped' THEN 1 ELSE 0 END) AS total,
SUM(CASE WHEN status='available' THEN 1 ELSE 0 END) AS available,
SUM(CASE WHEN status='borrowed' THEN 1 ELSE 0 END) AS borrowed,
SUM(CASE WHEN status='dropped' THEN 1 ELSE 0 END) AS dropped
FROM books
"));
?>

<div class="card">
    <div class="flex-between">
        <h2>Books</h2>
       <form method="get" class="filter-bar">
    <input type="hidden" name="page" value="books">

    <select name="filter">
        <option value="">All</option>
        <option value="status" <?= ($_GET['filter'] ?? '')=='status'?'selected':'' ?>>Status</option>
        <option value="author" <?= ($_GET['filter'] ?? '')=='author'?'selected':'' ?>>Author</option>
        <option value="book" <?= ($_GET['filter'] ?? '')=='book'?'selected':'' ?>>Book</option>
        <option value="isbn" <?= ($_GET['filter'] ?? '')=='isbn'?'selected':'' ?>>ISBN</option>
    </select>

    <input
        type="text"
        name="search"
        placeholder="Search..."
        value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
    >

    <button type="submit">Search</button>
</form>
    </div>

    <table>
    <tr>
        <th>S.No</th>
        <th>Book</th>
        <th>Author</th>
        <th>Edition</th>
        <th>ISBN</th>
        <th>Status</th>
    </tr>
    <?php $index = $offset + 1; while ($row = mysqli_fetch_assoc($res)): ?>
    <tr>
        <td><?= $index ?></td>
        <td><?= $row['book_name'] ?></td>
        <td><?= $row['author'] ?></td>
        <td><?= $row['edition'] ?></td>
        <td><?= $row['isbn'] ?></td>
       <td class="status <?= $row['status'] ?>">
    <?= ucfirst($row['status']) ?>
</td>
    </tr>
    <?php $index++; endwhile; ?>
</table>

<div class="pagination-center">
<?php
$pages = ceil($total / $limit);
$range = 2; // show 2 pages before & after current page

// first page
if ($page_no > $range + 1) {
    echo "<a href='?page=books&p=1&search=$search'>1</a>";
    if ($page_no > $range + 2) echo "...";
}

// pages around current
for ($i = max(1, $page_no - $range); $i <= min($pages, $page_no + $range); $i++) {
    $active = ($i == $page_no) ? 'active-page' : '';
    echo "<a class='$active' href='?page=books&p=$i&search=$search'>$i</a>";
}

// last page
if ($page_no < $pages - $range) {
    if ($page_no < $pages - $range - 1) echo "...";
    echo "<a href='?page=books&p=$pages&search=$search'>$pages</a>";
}
?>
</div>

    <!-- Summary & Update Button -->
<div class="book-summary flex-between">
    <div class="summary-left">
        <span>Total: <strong><?= $summary['total'] ?></strong></span>
        <span>|</span>
        <span>Available: <strong><?= $summary['available'] ?></strong></span>
        <span>|</span>
        <span>Borrowed: <strong><?= $summary['borrowed'] ?></strong></span>
        <span>|</span>
       <span>
Dropped:
<a href="dashboard.php?page=dropped">
<strong><?= $summary['dropped'] ?></strong>
</a>
</span>
</div>

    <div class="summary-right">
        <button class="update-btn" onclick="document.getElementById('isbnModal').style.display='flex';">
    Modify
</button>
    </div>
</div>

<!-- ================= ISBN Modal ================= -->
<div id="isbnModal" class="modal">
    <div class="modal-content">
        <h4>Enter ISBN of Available Book</h4>
        <form method="post">
            <input type="text" name="isbn_fetch" placeholder="Book ISBN" required>
            <button name="fetch_book">Fetch</button>
        </form>
        <span class="close" onclick="document.getElementById('isbnModal').style.display='none'">&times;</span>
    </div>
</div>

<!-- ================= Edit Modal ================= -->
<?php
if (isset($_POST['fetch_book'])) {
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn_fetch']);
   $book = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM books 
    WHERE isbn='$isbn' 
    AND status != 'dropped'
"));

 if ($book):
?>
<div id="editModal" class="modal" style="display:flex;">
    <div class="modal-content">
        <h4>Edit Book: <?= $book['book_name'] ?></h4>

        <!-- STATUS DISPLAY -->
        <p style="text-align:center;font-weight:bold;margin-bottom:10px;">
            Status:
            <span class="status <?= $book['status'] ?>">
                <?= ucfirst($book['status']) ?>
            </span>
        </p>

        <form method="post">
            <input type="hidden" name="isbn" value="<?= $book['isbn'] ?>">

            <input name="book_name" value="<?= $book['book_name'] ?>" required placeholder="Book Name">
            <input name="author" value="<?= $book['author'] ?>" required placeholder="Author Name">
            <input name="edition" value="<?= $book['edition'] ?>" required placeholder="Edition">
            <input name="isbn_display" value="<?= $book['isbn'] ?>" readonly placeholder="ISBN">

            <!-- UPDATE BUTTON (DISABLED IF BORROWED) -->
          <button
    name="update_book"
    <?php if ($book['status'] !== 'available'): ?>
        disabled
        style="background:#9ca3af;cursor:not-allowed;"
    <?php endif; ?>
    onclick="return confirm('Are you sure you want to update this book?');">
    Update Book
</button>

            <!-- DELETE BUTTON (ONLY IF AVAILABLE) -->
            <?php if ($book['status'] === 'available'): ?>
                <button 
                    name="delete_book"
                    style="background:#dc2626;margin-top:8px;"
                    onclick="return confirm('Are you sure you want to delete this book?');">
                    Delete Book
                </button>
            <?php endif; ?>
        </form>

        <span class="close" onclick="document.getElementById('editModal').style.display='none'">&times;</span>
    </div>
</div>
<?php
    else:
        echo "<p class='error'>ISBN not found!</p>";
    endif;
}
?>
      <?php endif; ?>

 
       <!-- ================= borrow ================= -->

        <?php if ($page == 'borrow'): ?>

    <?php
    if (isset($_POST['borrow'])) {
        $isbn    = mysqli_real_escape_string($conn, $_POST['isbn']);
        $person  = mysqli_real_escape_string($conn, $_POST['person_name']);
        $student = mysqli_real_escape_string($conn, $_POST['student_id']);
        $contact = mysqli_real_escape_string($conn, $_POST['contact']);
        if (!preg_match('/^[0-9]{10}$/', $contact)) {
    echo "<p class='error'>Contact number must be exactly 10 digits</p>";
    exit;
}
        $due     = $_POST['due_date'];

        // FIXED: Added missing quote and closing parenthesis below
        $check_book = mysqli_query($conn, "SELECT * FROM books WHERE isbn='$isbn' AND status='available' AND status != 'dropped'");
        $book = mysqli_fetch_assoc($check_book);

        if (!$book) {
            echo "<p style='color:red; font-weight:bold'>Book not available or invalid ISBN</p>";
        } else {
            // Insert borrow record
            $book_name = mysqli_real_escape_string($conn, $book['book_name']);
            mysqli_query($conn, "
                INSERT INTO borrow 
                (person_name, student_id, contact, isbn, book_name, borrow_date, due_date) 
                VALUES ('$person', '$student', '$contact', '$isbn', '$book_name', CURDATE(), '$due')
            ");

            // Update book status to borrowed
            mysqli_query($conn, "UPDATE books SET status='borrowed' WHERE isbn='$isbn'");

            echo "<p class='success'>Book borrowed successfully</p>";
        }
    }
    ?>

    <div class="card">
        <h2>Borrow Book</h2>
        <form method="post">
            <input name="person_name" placeholder="Student Name" required>
            <input name="student_id" placeholder="Student ID" required>
            <input type="tel" name="contact" placeholder="Contact Number"pattern="[0-9]{10}" maxlength="10" required>
            <input name="isbn" placeholder="Book ISBN" required>
            <input type="date" name="due_date" required>
            <button name="borrow">Borrow</button>
        </form>
    </div>

<?php endif; ?>
<?php if ($page == 'dropped'): ?>

<?php
$dropped_books = mysqli_query($conn,"
SELECT * FROM books
WHERE status='dropped'
ORDER BY dropped_date DESC
");
?>

<h2>Dropped Books History</h2>

<table border="1" cellpadding="10">
<tr>
<th>S.No</th>
<th>ISBN</th>
<th>Book Name</th>
<th>Author</th>
<th>Dropped Date</th>
</tr>

<?php
$i = 1;
while($row = mysqli_fetch_assoc($dropped_books)){
?>

<tr>
<td><?php echo $i++; ?></td>
<td><?php echo $row['isbn']; ?></td>
<td><?php echo $row['book_name']; ?></td>
<td><?php echo $row['author']; ?></td>
<td><?php echo $row['dropped_date']; ?></td>
</tr>

<?php } ?>

</table>

<?php endif; ?>




        <!-- ================= RETURN BOOK ================= -->
        <?php if ($page == 'return'): ?>

            <?php
            if (isset($_POST['return'])) {
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    $return_date = $_POST['return_date'];

    // Check if the book is currently borrowed
    $borrow = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT * FROM borrow WHERE isbn='$isbn' AND returned=0
    "));

    if (!$borrow) {
        echo "<p style='color:red; font-weight:bold'>No borrowed book found with this ISBN</p>";
    } else {
        // Mark borrow as returned
        mysqli_query($conn, "
            UPDATE borrow SET
            return_date = '$return_date',
            returned = 1
            WHERE isbn='$isbn' AND returned=0
        ");

        // Update book status back to available
        mysqli_query($conn, "
            UPDATE books SET status='available'
            WHERE isbn='$isbn'
        ");

        echo "<p class='success'>Book returned successfully</p>";
    }
            }    
            ?>

            <div class="card">
    <h2>Return Book</h2>
    <form method="post">
        <input name="isbn" placeholder="Book ISBN" required>
        <input type="date" name="return_date" value="<?= date('Y-m-d') ?>" required>
        <button name="return">Return</button>
    </form>
</div>

        <?php endif; ?>

        <!-- ================= DUE & FINE ================= -->

        <?php if ($page == 'due'): ?>

            <div class="card">
                <h2>Due & Fine</h2>
                <table>
    <tr>
        <th>Student Name</th>
        <th>Student ID</th>
        <th>Contact</th>
        <th>Book</th>
        <th>ISBN</th>
        <th>Due Date</th>
        <th>Return Date</th>
        <th>Fine</th>
    </tr>
 <?php
$res = mysqli_query($conn, "SELECT * FROM borrow");
while ($r = mysqli_fetch_assoc($res)):

    $fine = 0;
    $today = date('Y-m-d');

    // If book is returned, use return_date, else use today
    $endDate = $r['return_date'] ?: $today;

    if ($r['due_date'] && strtotime($endDate) > strtotime($r['due_date'])) {
        $days = (strtotime($endDate) - strtotime($r['due_date'])) / 86400;
        $fine = $days * 2; // ₹2 per day
    }
?>
<tr class="<?= ($fine > 0 && !$r['returned']) ? 'overdue' : '' ?>">
    <td><?= $r['person_name'] ?></td>
    <td><?= $r['student_id'] ?></td>
    <td><?= $r['contact'] ?></td>
    <td><?= $r['book_name'] ?></td>
    <td><?= $r['isbn'] ?></td>
    <td><?= $r['due_date'] ?></td>
    <td><?= $r['return_date'] ?></td>
    <td>
<?php if ($fine > 0 && !$r['fine_paid']): ?>
    ₹<?= $fine ?>
    <form method="post" style="margin-top:5px;">
        <input type="hidden" name="borrow_id" value="<?= $r['borrow_id'] ?>">
        <button name="pay_fine" class="pay-fine-btn">
            Pay Fine
        </button>
    </form>
<?php elseif ($fine > 0 && $r['fine_paid']): ?>
    <span class="paid">Paid</span>
<?php else: ?>
    ₹0
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
                </table>
            </div>

        <?php endif; ?>

    </div>
</div>

<script>
    setTimeout(() => {
        const msg = document.querySelector('.success');
        if(msg) msg.style.display = 'none';
    }, 5000); // hide after 5 seconds

function confirmLogout() {
    return confirm("Are you sure you want to logout?");
}

// Example: Add more confirmations if needed
function confirmDelete() {
    return confirm("Are you sure you want to delete this book?");
}

function confirmUpdate() {
    return confirm("Are you sure you want to update this book?");
}
</script>

</body>
</html>