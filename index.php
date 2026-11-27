<?php
// 1. DATABASE CONNECTION (server)
$conn = new mysqli("localhost", "root", "", "office_supplies");

if ($conn->connect_error) {
    die("Connection failed");
}

$message = "";

// 2. ADD SUPPLY: where can you add supplies 
if (isset($_POST['add'])) {

    $name = trim($_POST['name']);
    $quantity = $_POST['quantity'];
    $category = trim($_POST['category']);

    if ($name == "" || $category == "" ||
        $quantity === "" || !ctype_digit($quantity)) {

        $message = "Invalid input!";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO supplies (name, quantity, category)
             VALUES (?, ?, ?)"
        );

        $qty = (int)$quantity;
        $stmt->bind_param("sis", $name, $qty, $category);
        $stmt->execute();

        $message = "Supply added!";
    }
}

// 3. UPDATE SUPPLY: to update ang supply which are 
if (isset($_POST['update'])) {

    $id = (int)$_POST['id'];
    $name = trim($_POST['name']);
    $quantity = $_POST['quantity'];
    $category = trim($_POST['category']);

    if ($name == "" || $category == "" ||
        $quantity === "" || !ctype_digit($quantity)) {

        $message = "Invalid input!";

    } else {

        $stmt = $conn->prepare(
            "UPDATE supplies SET name=?, quantity=?, category=? WHERE id=?"
        );

        $qty = (int)$quantity;
        $stmt->bind_param("sisi", $name, $qty, $category, $id);
        $stmt->execute();

        $message = "Supply updated!";
    }
}

// 4. DELETE SUPPLY: by word itelf delete / delete ang data
if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM supplies WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $message = "Supply deleted!";
}

// 5. GET SUPPLY FOR EDITING: edit supplies stock
$edit = null;

if (isset($_GET['edit'])) {

    $id = (int)$_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM supplies WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $edit = $stmt->get_result()->fetch_assoc();
}

// 6. DISPLAY SUPPLIES
$result = $conn->query("SELECT * FROM supplies ORDER BY id DESC");
?>
<!-- HTML CODE... FOR THE WEBSITE -->
<!DOCTYPE html>
<html>
<head>
    <title>Office Supplies Manager</title>
</head>
<body>

<h1>Office Supplies Manager</h1>

<p><?php echo htmlspecialchars($message); ?></p>

<h2><?php echo $edit ? "Update Supply" : "Add Supply"; ?></h2>

<form method="POST">

    <?php if ($edit): ?>
        <input type="hidden" name="id"
        value="<?php echo $edit['id']; ?>">
    <?php endif; ?>

    <input type="text" name="name"
        placeholder="Supply Name"
        value="<?php echo htmlspecialchars($edit['name'] ?? ''); ?>"
        required>

    <input type="number" name="quantity"
        placeholder="Quantity"
        min="0" step="1"
        value="<?php echo htmlspecialchars((string)($edit['quantity'] ?? '')); ?>"
        required>
            <!-- SELECTED ITEMS SUCH AS : PAPER, WRITING, EQUIPMENT, ETC. -->
    <select name="category" required>
        <option value="">Select Category</option>
        <option value="Paper" <?php if (($edit['category'] ?? '') == 'Paper') echo 'selected'; ?>>Paper</option>
        <option value="Writing" <?php if (($edit['category'] ?? '') == 'Writing') echo 'selected'; ?>>Writing</option>
        <option value="Equipment" <?php if (($edit['category'] ?? '') == 'Equipment') echo 'selected'; ?>>Equipment</option>
        <option value="Other" <?php if (($edit['category'] ?? '') == 'Other') echo 'selected'; ?>>Other</option>
    </select>

    <?php if ($edit): ?>
        <button type="submit" name="update">Update</button>
        <a href="index.php">Cancel</a>
    <?php else: ?>
        <button type="submit" name="add">Add Supply</button>
    <?php endif; ?>

</form>

<hr>

<h2>Supply List</h2>
 <!-- table name  in header -->
<table border="1" cellpadding="10">
<tr>
    <th>Name</th>
    <th>Quantity</th>
    <th>Category</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo htmlspecialchars($row['name']); ?></td>
    <td><?php echo $row['quantity']; ?></td>
    <td><?php echo htmlspecialchars($row['category']); ?></td>

    <td>
        <?php echo ($row['quantity'] <= 5) ? "LOW STOCK" : "Available"; ?>
    </td>

    <td>
        <a href="index.php?edit=<?php echo $row['id']; ?>">Edit</a>

        |

        <a href="index.php?delete=<?php echo $row['id']; ?>"
        onclick="return confirm('Delete this supply?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>

</table>

<?php $conn->close(); ?>

</body>
</html>
