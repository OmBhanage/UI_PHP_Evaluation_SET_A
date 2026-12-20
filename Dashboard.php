<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: Login.php");
    exit;
}

$userName = $_SESSION['name'] ?? 'User';
$message = '';

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_plant'])) {
    $plantName =$_POST['P_name'];
    $botanicalName =$_POST['B_name'];
    $category =$_POST['P_Category'];
    $price =$_POST['Selling_Price'];
    $quantity =$_POST['Available_Quantity'];
    $sunlight =$_POST['Sunlight_Requirement'];
    $watering =$_POST['Watering_Frequency'];
    $supplierEmail =$_POST['Supplier_Email'];
    $addedDate =$_POST['Added_Date'];

    $sql = $conn->prepare(
        "insert into plants
        (P_name, B_name, P_Category, Selling_Price, Available_Quantity,
         Sunlight_Requirement, Watering_Frequency, Supplier_Email, Added_Date)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $sql->bind_param(
        'sssiiisss',
        $plantName,
        $botanicalName,
        $category,
        $price,
        $quantity,
        $sunlight,
        $watering,
        $supplierEmail,
        $addedDate
    );

    if ($sql->execute()) {
        $message = 'Plant added successfully.';
    } else {
        $message = 'Unable to add plant.';
    }
    $sql->close();
}

    $plants = $conn->query("select id, P_name, B_name, P_Category, Selling_Price, Available_Quantity,
                                   Sunlight_Requirement, Watering_Frequency, Supplier_Email, Added_Date
                            from plants");

?>

<!DOCTYPE html>
<html>
<head>
    <title>GreenLeaf Dashboard</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .carousel img {
            height: 450px;
            object-fit: cover;
        }

        .toast {
            width: auto;
        }

        @media (max-width: 768px) {
            .carousel img {
                height: 300px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="Dashboard.php">GreenLeaf</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarGreenLeaf">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarGreenLeaf">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                    <button class="btn btn-warning me-2 my-1" type="button" data-bs-toggle="modal" data-bs-target="#addPlantModal">Add Plant</button>
                </li>
                <li class="nav-item">
                    <a class="btn btn-danger my-1" href="Logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1080;">
    <div id="welcomeToast" class="toast show align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                Welcome, <?php echo htmlspecialchars($userName); ?>! You are logged in.
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<div class="container mt-4 mb-5">
    <h2 class="text-center mb-4">GreenLeaf Plants</h2>
    <?php if ($message !== ''): ?>
        <div class="alert <?php echo str_contains($message, 'successfully') ? 'alert-success' : 'alert-danger'; ?> alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div id="plantCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#plantCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#plantCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#plantCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://images.unsplash.com/photo-1485955900006-10f4d324d411?auto=format&fit=crop&w=1400&q=80" class="d-block w-100" alt="Indoor plants">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Indoor Plants</h5>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1497250681960-ef046c08a56e?auto=format&fit=crop&w=1400&q=80" class="d-block w-100" alt="Flowering plants">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Flowering Plants</h5>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1400&q=80" class="d-block w-100" alt="Outdoor plants">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Outdoor Plants</h5>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#plantCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#plantCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="table-responsive mt-4">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-success">
                <tr>
                    <th>Name</th>
                    <th>Botanical Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Sunlight</th>
                    <th>Watering</th>
                    <th>Supplier</th>
                    <th>Added Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($plants && $plants->num_rows > 0): ?>
                    <?php while ($plant = $plants->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($plant['P_name']); ?></td>
                            <td><?php echo htmlspecialchars($plant['B_name']); ?></td>
                            <td><?php echo htmlspecialchars($plant['P_Category']); ?></td>
                            <td><?php echo htmlspecialchars($plant['Selling_Price']); ?></td>
                            <td><?php echo htmlspecialchars($plant['Available_Quantity']); ?></td>
                            <td><?php echo htmlspecialchars($plant['Sunlight_Requirement']); ?></td>
                            <td><?php echo htmlspecialchars($plant['Watering_Frequency']); ?></td>
                            <td><?php echo htmlspecialchars($plant['Supplier_Email']); ?></td>
                            <td><?php echo htmlspecialchars($plant['Added_Date']); ?></td>
                            <td>
                                <a class="btn btn-sm btn-danger"
                                   href="Delete.php?id=<?php echo (int) $plant['id']; ?>"
                                   onclick="return confirm('Delete this plant?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="text-center">No plants found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addPlantModal" tabindex="-1" aria-labelledby="addPlantModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPlantModalLabel">Add Plant</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="Dashboard.php">
                <input type="hidden" name="add_plant" value="1">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="P_name" class="form-label">Plant Name</label>
                            <input type="text" class="form-control" id="P_name" name="P_name" maxlength="50" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="B_name" class="form-label">Botanical Name</label>
                            <input type="text" class="form-control" id="B_name" name="B_name" maxlength="50" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="P_Category" class="form-label">Category</label>
                            <input type="text" class="form-control" id="P_Category" name="P_Category" maxlength="50" required>
                            
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="Selling_Price" class="form-label">Selling Price</label>
                            <input type="number" class="form-control" id="Selling_Price" name="Selling_Price" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="Available_Quantity" class="form-label">Available Quantity</label>
                            <input type="number" class="form-control" id="Available_Quantity" name="Available_Quantity" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="Sunlight_Requirement" class="form-label">Sunlight Requirement</label>
                            <input type="text" class="form-control" id="Sunlight_Requirement" name="Sunlight_Requirement" maxlength="50" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="Watering_Frequency" class="form-label">Watering Frequency</label>
                            <input type="text" class="form-control" id="Watering_Frequency" name="Watering_Frequency" maxlength="50" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="Supplier_Email" class="form-label">Supplier Email</label>
                            <input type="email" class="form-control" id="Supplier_Email" name="Supplier_Email" maxlength="100" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="Added_Date" class="form-label">Added Date</label>
                            <input type="date" class="form-control" id="Added_Date" name="Added_Date" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save Plant</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>