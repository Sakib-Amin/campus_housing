<?php
session_start();
// Security: Only Owners allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Owner') {
    header("Location: ../../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post New Room - Campus Housing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
        }
        .form-container {
            max-width: 700px;
            margin: 50px auto;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .btn-primary {
            background-color: #4e73df;
            border: none;
            padding: 12px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #2e59d9;
        }
        .form-label {
            font-weight: 600;
            color: #444;
        }
        .utility-box {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 15px;
        }
        .header-gradient {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary mb-3">← Back to Dashboard</a>
        
        <div class="card">
            <div class="header-gradient">
                <h3 class="mb-0">List a New Room</h3>
                <p class="mb-0 opacity-75">Fill in the details to find a renter</p>
            </div>
            <div class="card-body p-4">
                <form action="../../actions/add_room_action.php" method="POST">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Room Number / Title</label>
                            <input type="text" name="room_number" class="form-control" placeholder="e.g. Room 202" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Monthly Price ($)</label>
                            <input type="number" name="price" class="form-control" step="0.01" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Location / Address</label>
                        <input type="text" name="location" class="form-control" placeholder="e.g. 123 University Ave" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Room Type</label>
                        <select name="room_type" class="form-select" required>
                            <option value="" disabled selected>Select type...</option>
                            <option value="Single">Single Room</option>
                            <option value="Shared">Shared Room</option>
                            <option value="Studio">Studio Apartment</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label d-block">Utilities Included</label>
                        <div class="utility-box">
                            <div class="row">
                                <div class="col-6 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="utilities[]" value="Wifi" id="wifi">
                                        <label class="form-check-label" for="wifi">High-speed Wifi</label>
                                    </div>
                                </div>
                                <div class="col-6 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="utilities[]" value="Electricity" id="elec">
                                        <label class="form-check-label" for="elec">Electricity</label>
                                    </div>
                                </div>
                                <div class="col-6 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="utilities[]" value="Water" id="water">
                                        <label class="form-check-label" for="water">Water</label>
                                    </div>
                                </div>
                                <div class="col-6 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="utilities[]" value="Gas" id="gas">
                                        <label class="form-check-label" for="gas">Gas</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 shadow-sm">Publish Listing</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>