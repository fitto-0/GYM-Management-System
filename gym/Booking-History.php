<?php 
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once('include/config.php');

// Check if user is logged in
if(!isset($_SESSION["uid"]) || empty($_SESSION["uid"])) {   
    header('location:login.php');
    exit();
}

$uid = (int)$_SESSION['uid'];

// Debug: Check if user ID is set
if(empty($uid)) {
    die('Error: User ID not found in session');
}

try {
    // Check database connection
    if(!isset($dbh)) {
        throw new Exception('Database connection not established');
    }

    // Fetch user's booking history with error handling
    $sql = "SELECT b.id as bookingid, b.booking_date as bookingdate, 'active' as status, 
                   p.titlename as title, p.Price, p.PackageDuratiobn as PackageDuration,
                   c.category_name, CONCAT(u.fname, ' ', u.lname) as fullname
            FROM tblbooking b
            JOIN tbladdpackage p ON b.package_id = p.id
            JOIN tblcategory c ON p.category = c.id
            JOIN tbluser u ON b.userid = u.id
            WHERE b.userid = :uid
            ORDER BY b.booking_date DESC";

    $query = $dbh->prepare($sql);
    if(!$query) {
        throw new Exception('Failed to prepare query: ' . implode(' ', $dbh->errorInfo()));
    }

    $query->bindParam(':uid', $uid, PDO::PARAM_INT);
    
    if(!$query->execute()) {
        throw new Exception('Query execution failed: ' . implode(' ', $query->errorInfo()));
    }
    
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    
    // Debug: Output query results for testing
    // echo "<pre>"; print_r($results); echo "</pre>";
    
} catch (PDOException $e) {
    die('Database error: ' . $e->getMessage());
} catch (Exception $e) {
    die('Error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Bookings | EliteFit Gym</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="View your booking history with EliteFit Gym">
    
    <!-- Favicon -->
    <link rel="icon" href="img/favicon.ico">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="css/modern-style.css">
    
    <style>
        .booking-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            min-height: 100vh;
        }
        
        .booking-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .booking-header {
            background: linear-gradient(145deg, #2a2a72 0%, #4a00e0 100%);
            color: #fff;
            padding: 20px 30px;
            position: relative;
        }
        
        .booking-header h2 {
            margin: 0;
            font-weight: 700;
            font-size: 24px;
        }
        
        .booking-body {
            padding: 30px;
        }
        
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background-color: #2a2a72;
            color: #fff;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            border: none;
            padding: 15px 20px;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
        }
        
        .table tbody tr:hover {
            background-color: rgba(42, 42, 114, 0.05);
            transform: translateY(-2px);
        }
        
        .table tbody td {
            padding: 15px 20px;
            vertical-align: middle;
            border-color: #f0f0f0;
        }
        
        .badge {
            padding: 8px 12px;
            font-weight: 500;
            border-radius: 6px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .badge-success {
            background-color: #28a74520;
            color: #28a745;
        }
        
        .badge-warning {
            background-color: #ffc10720;
            color: #ffc107;
        }
        
        .badge-danger {
            background-color: #dc354520;
            color: #dc3545;
        }
        
        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .btn-action i {
            margin-right: 5px;
            font-size: 0.9rem;
        }
        
        .btn-view {
            background-color: #2a2a72;
            color: #fff;
            border: 1px solid #2a2a72;
        }
        
        .btn-view:hover {
            background-color: #1a1a52;
            border-color: #1a1a52;
            color: #fff;
        }
        
        .btn-cancel {
            background-color: #fff;
            color: #dc3545;
            border: 1px solid #dc3545;
        }
        
        .btn-cancel:hover {
            background-color: #dc3545;
            color: #fff;
        }
        
        .no-bookings {
            text-align: center;
            padding: 50px 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .no-bookings i {
            font-size: 48px;
            color: #6c757d;
            margin-bottom: 20px;
            opacity: 0.7;
        }
        
        .no-bookings h3 {
            color: #2a2a72;
            margin-bottom: 15px;
        }
        
        .no-bookings p {
            color: #6c757d;
            margin-bottom: 25px;
        }
        
        .btn-explore {
            background: linear-gradient(145deg, #2a2a72 0%, #4a00e0 100%);
            color: #fff;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        
        .btn-explore:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(42, 42, 114, 0.3);
            color: #fff;
        }
        
        @media (max-width: 768px) {
            .booking-header {
                text-align: center;
            }
            
            .table thead {
                display: none;
            }
            
            .table, .table tbody, .table tr, .table td {
                display: block;
                width: 100%;
            }
            
            .table tr {
                margin-bottom: 20px;
                border-radius: 10px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
                overflow: hidden;
            }
            
            .table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
                border-bottom: 1px solid #f0f0f0;
            }
            
            .table td::before {
                content: attr(data-label);
                position: absolute;
                left: 20px;
                width: 45%;
                padding-right: 15px;
                font-weight: 600;
                text-align: left;
                color: #2a2a72;
            }
            
            .btn-group {
                justify-content: flex-end;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Page Preloder -->

	<?php include 'include/header.php';?>
	<!-- Header Section end -->
	                                                                              
	<!-- Page top Section -->
	<section class="page-top-section set-bg" data-setbg="img/page-top-bg.jpg">
		<div class="container">
			<div class="row">
				<div class="col-lg-7 m-auto text-white">
					<h2>Booking History</h2>
					
				</div>
			</div>
		</div>
	</section>
	<!-- Page top Section end -->

<!-- Booking History Section -->
<section class="booking-section">
    <div class="container">
        <div class="row justify-content-center" data-aos="fade-up">
            <div class="col-lg-10">
                <div class="booking-card">
                    <div class="booking-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h2><i class="fas fa-calendar-alt me-2"></i> My Bookings</h2>
                            <span class="badge bg-light text-dark"><?php echo $query->rowCount(); ?> bookings</span>
                        </div>
                    </div>
                    <div class="booking-body">
                        <?php if($query->rowCount() > 0) { ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Booking Date</th>
                                            <th>Package</th>
                                            <th>Category</th>
                                            <th>Duration</th>
                                            <th>Price</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $cnt = 1;
                                        foreach($results as $result) { 
                                            // Format date
                                            $bookingDate = date('d M Y', strtotime($result->bookingdate));
                                            // Determine status (this is a placeholder - adjust based on your status logic)
                                            $status = 'active'; // You would get this from your database
                                            $statusClass = $status === 'active' ? 'badge-success' : 'badge-warning';
                                        ?>
                                        <tr data-booking-id="<?php echo htmlentities($result->bookingid); ?>">
                                            <td data-label="#"><?php echo $cnt; ?></td>
                                            <td data-label="Booking Date">
                                                <div class="fw-medium"><?php echo $bookingDate; ?></div>
                                                <small class="text-muted"><?php echo date('h:i A', strtotime($result->bookingdate)); ?></small>
                                            </td>
                                            <td data-label="Package">
                                                <div class="fw-medium"><?php echo htmlentities($result->title ?? ''); ?></div>
                                                <small class="text-muted"><?php echo htmlentities($result->PackageName ?? ''); ?></small>
                                            </td>
                                            <td data-label="Category">
                                                <span class="badge bg-light text-dark"><?php echo htmlentities($result->category_name); ?></span>
                                            </td>
                                            <td data-label="Duration">
                                                <?php echo htmlentities($result->PackageDuration ?? ''); ?>
                                            </td>
                                            <td data-label="Price">
                                                <span class="fw-bold">$<?php echo number_format($result->Price, 2); ?></span>
                                            </td>
                                            <td data-label="Status">
                                                <span class="badge <?php echo $statusClass; ?>">
                                                    <?php echo ucfirst($status); ?>
                                                </span>
                                            </td>
                                            <td data-label="Actions">
                                                <div class="btn-group" role="group">
                                                    <a href="booking-details.php?bookingid=<?php echo htmlentities($result->bookingid); ?>" 
                                                       class="btn btn-sm btn-action btn-view me-2">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-action btn-cancel" 
                                                            data-bs-toggle="modal" data-bs-target="#cancelBookingModal"
                                                            data-booking-id="<?php echo htmlentities($result->bookingid); ?>">
                                                        <i class="fas fa-times"></i> Cancel
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php $cnt++; } ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php } else { ?>
                            <div class="no-bookings" data-aos="fade-up">
                                <i class="far fa-calendar-times"></i>
                                <h3>No Bookings Found</h3>
                                <p>You haven't made any bookings yet. Explore our membership plans and start your fitness journey today!</p>
                                <a href="index.php#pricing" class="btn btn-explore">
                                    <i class="fas fa-dumbbell me-2"></i>Explore Plans
                                </a>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cancel Booking Modal -->
<div class="modal fade" id="cancelBookingModal" tabindex="-1" aria-labelledby="cancelBookingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cancelBookingModalLabel">Cancel Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to cancel this booking? This action cannot be undone.</p>
                <p class="text-muted small">Note: Refund will be processed according to our cancellation policy.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger" id="confirmCancelBtn">Yes, Cancel Booking</button>
            </div>
        </div>
    </div>
</div>
	<!-- Trainers Section end -->



	<!-- Footer Section -->
<?php include 'include/footer.php'; ?>
	<!-- Footer Section end -->
	
	<div class="back-to-top">
        <i class="fas fa-arrow-up"></i>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Custom Scripts -->
    <script>
        // Initialize AOS Animation
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Back to top button
        const backToTop = document.querySelector('.back-to-top');
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTop.classList.add('show');
            } else {
                backToTop.classList.remove('show');
            }
        });

        // Smooth scroll to top
        backToTop.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Handle booking cancellation
        document.addEventListener('DOMContentLoaded', function() {
            const cancelModal = document.getElementById('cancelBookingModal');
            const confirmCancelBtn = document.getElementById('confirmCancelBtn');
            let bookingIdToCancel = null;
            
            // Set up event listeners for cancel buttons
            document.querySelectorAll('.btn-cancel').forEach(button => {
                button.addEventListener('click', function() {
                    bookingIdToCancel = this.getAttribute('data-booking-id');
                });
            });

            // Handle confirmation of cancellation
            if (confirmCancelBtn) {
                confirmCancelBtn.addEventListener('click', function() {
                    if (bookingIdToCancel) {
                        // Show loading state
                        this.disabled = true;
                        this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Cancelling...';
                        
                        // In a real application, you would make an AJAX call here
                        // For now, we'll simulate a successful response after 1 second
                        setTimeout(() => {
                            // Show success message
                            const alertDiv = document.createElement('div');
                            alertDiv.className = 'alert alert-success mt-3';
                            alertDiv.setAttribute('role', 'alert');
                            alertDiv.innerHTML = 'Your booking has been cancelled successfully!';
                            
                            // Insert the alert before the table
                            const table = document.querySelector('.table-responsive');
                            if (table) {
                                table.parentNode.insertBefore(alertDiv, table);
                            }
                            
                            // Remove the cancelled booking from the table
                            const bookingRow = document.querySelector(`tr[data-booking-id="${bookingIdToCancel}"]`);
                            if (bookingRow) {
                                bookingRow.style.opacity = '0';
                                setTimeout(() => {
                                    bookingRow.remove();
                                    
                                    // Update booking count
                                    const bookingCount = document.querySelectorAll('tbody tr').length;
                                    const countBadge = document.querySelector('.badge.bg-light');
                                    if (countBadge) {
                                        countBadge.textContent = `${bookingCount} booking${bookingCount !== 1 ? 's' : ''}`;
                                    }
                                    
                                    // If no bookings left, show the no-bookings message
                                    if (bookingCount === 0) {
                                        const noBookingsDiv = document.createElement('div');
                                        noBookingsDiv.className = 'no-bookings text-center py-5';
                                        noBookingsDiv.innerHTML = `
                                            <i class="far fa-calendar-times fa-4x mb-3 text-muted"></i>
                                            <h3>No Bookings Found</h3>
                                            <p class="text-muted">You don't have any active bookings at the moment.</p>
                                            <a href="index.php#pricing" class="btn btn-primary mt-2">Explore Membership Plans</a>
                                        `;
                                        document.querySelector('.booking-body').innerHTML = '';
                                        document.querySelector('.booking-body').appendChild(noBookingsDiv);
                                    }
                                }, 300);
                            }
                            
                            // Hide the modal
                            const modal = bootstrap.Modal.getInstance(cancelModal);
                            if (modal) {
                                modal.hide();
                            }
                            
                            // Reset the button
                            this.disabled = false;
                            this.textContent = 'Yes, Cancel Booking';
                            
                            // Remove the alert after 5 seconds
                            setTimeout(() => {
                                if (alertDiv.parentNode) {
                                    alertDiv.remove();
                                }
                            }, 5000);
                            
                        }, 1000);
                    }
                });
            }
            
            // Reset the confirm button when modal is hidden
            if (cancelModal) {
                cancelModal.addEventListener('hidden.bs.modal', function () {
                    const confirmBtn = document.getElementById('confirmCancelBtn');
                    if (confirmBtn) {
                        confirmBtn.disabled = false;
                        confirmBtn.innerHTML = 'Yes, Cancel Booking';
                    }
                });
            }
        });
    </script>
    
    <style>
        /* Base styles for better readability */
        body {
            font-family: 'Poppins', sans-serif;
            color: #2d3748;
            line-height: 1.6;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            color: #1a202c;
        }
        
        /* Improved text contrast */
        .text-muted {
            color: #718096 !important;
        }
        
        /* Card and section styling */
        .booking-card {
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border-radius: 12px;
            overflow: hidden;
        }
        
        .booking-header {
            background: linear-gradient(135deg, #2a2a72 0%, #4a42e8 100%);
            color: white;
            padding: 1.5rem;
        }
        
        .booking-header h2 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        /* Table improvements */
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background-color: #f7fafc;
            border-bottom: 2px solid #e2e8f0;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: #4a5568;
            padding: 1rem;
        }
        
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-color: #edf2f7;
        }
        
        /* Status badges */
        .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
            font-size: 0.75em;
            border-radius: 4px;
        }
        
        .badge-success {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .badge-danger {
            background-color: #fee2e2;
            color: #b91c1c;
        }
        
        /* Buttons */
        .btn {
            font-weight: 500;
            padding: 0.5rem 1.25rem;
            border-radius: 6px;
            transition: all 0.2s ease;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #2a2a72 0%, #4a42e8 100%);
            border: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(74, 66, 232, 0.2);
        }
        
        /* No bookings message */
        .no-bookings {
            padding: 3rem 1rem;
            text-align: center;
        }
        
        .no-bookings i {
            font-size: 3rem;
            color: #cbd5e0;
            margin-bottom: 1rem;
            display: block;
        }
        
        .no-bookings h3 {
            color: #2d3748;
            margin-bottom: 0.5rem;
        }
        
        /* Back to top button */
        .back-to-top {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 99;
            background: #2a2a72;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border: none;
            cursor: pointer;
        }
        
        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }
        
        .back-to-top:hover {
            background: #4a42e8;
            transform: translateY(-3px);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .booking-header {
                padding: 1rem;
            }
            
            .booking-header h2 {
                font-size: 1.25rem;
            }
            
            .table td {
                padding: 0.75rem 0.5rem;
            }
            
            .btn {
                padding: 0.4rem 0.8rem;
                font-size: 0.85rem;
            }
        }
    </style>
</body>
</html>