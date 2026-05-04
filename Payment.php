<?php
// 1. Database Connection
// Ensure your database.php file uses: $conn = new mysqli("localhost", "root", "", "pp25");
require "database.php"; 

// 2. Class Definition
class Payment {
    private $db;
    private $table = "tbl_payment"; // Updated to match your screenshot

    public $student_id;
    public $amount;
    public $payment_date;
    public $payment_method;
    public $status;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }

    /**
     * Create a new payment record
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (Student_ID, Amount, Payment_Date, Payment_Method, Status) 
                  VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($query);
        
        // Check if prepare failed
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("idsss", 
            $this->student_id, 
            $this->amount, 
            $this->payment_date, 
            $this->payment_method, 
            $this->status
        );

        return $stmt->execute();
    }

    /**
     * Read all payments
     */
    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY Payment_ID DESC";
        return $this->db->query($query);
    }
}

// 3. Logic: Instantiate and Handle Form Post
$paymentObj = new Payment($conn); 
$message = "";

if (isset($_POST['submit'])) {
    $paymentObj->student_id = $_POST['student_id'];
    $paymentObj->amount = $_POST['amount'];
    $paymentObj->payment_date = $_POST['payment_date'];
    $paymentObj->payment_method = $_POST['payment_method'];
    $paymentObj->status = $_POST['status'];

    if ($paymentObj->create()) {
        $message = "Payment saved successfully!";
    } else {
        $message = "Error saving payment. Please check your database.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Management System</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; padding: 40px; color: #333; }
        .container { max-width: 900px; margin: auto; }
        .form-container { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px; }
        h2 { border-bottom: 2px solid #007bff; padding-bottom: 10px; margin-top: 0; }
        
        input, select, button { padding: 10px; margin: 5px 0; border: 1px solid #ddd; border-radius: 4px; }
        input[type="number"], input[type="date"], select { width: calc(20% - 15px); min-width: 150px; }
        button { background: #007bff; color: white; border: none; cursor: pointer; transition: 0.3s; padding: 10px 20px; }
        button:hover { background: #0056b3; }

        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #f8f9fa; color: #555; text-transform: uppercase; font-size: 13px; }
        tr:hover { background-color: #f1f1f1; }
        
        .status-success { color: green; font-weight: bold; }
        .status-pending { color: orange; font-weight: bold; }
        .alert { padding: 10px; background: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <h2>Add New Payment</h2>
        <?php if ($message): ?>
            <div class="alert"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="number" name="student_id" placeholder="Student ID" required>
            <input type="number" step="0.01" name="amount" placeholder="Amount ($)" required>
            <input type="date" name="payment_date" required>
            
            <select name="payment_method">
                <option value="Cash">Cash</option>
                <option value="Credit Card">Credit Card</option>
                <option value="Online Transfer">Online Transfer</option>
            </select>
            
            <select name="status">
                <option value="Success">Success</option>
                <option value="Pending">Pending</option>
            </select>
            
            <button type="submit" name="submit">Save Payment</button>
        </form>
    </div>

    <h2>Payment Records</h2>
    <table>
        <thead>
            <tr>
                <th>Payment_ID</th>
                <th>Student_ID</th>
                <th>Amount</th>
                <th>Payment_Date</th>
                <th>Payment_Method</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $paymentObj->readAll();
            if ($result && $result->num_rows > 0):
                while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $row['Payment_ID']; ?></td>
                    <td>ID: <?php echo $row['Student_ID']; ?></td>
                    <td>$<?php echo number_format($row['Amount'], 2); ?></td>
                    <td><?php echo date("M d, Y", strtotime($row['Payment_Date'])); ?></td>
                    <td><?php echo $row['Payment_Method']; ?></td>
                    <td>
                        <span class="<?php echo ($row['Status'] == 'Success') ? 'status-success' : 'status-pending'; ?>">
                            <?php echo $row['Status']; ?>
                        </span>
                    </td>
                </tr>
                <?php endwhile; 
            else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #999;">No payment records found in tbl_payment.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>