<?php
require('include/connection.php');
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['email'];
$query = "SELECT fullname FROM admin_tbl WHERE email = '$email'";
$result = mysqli_query($connection, $query);
$row = mysqli_fetch_assoc($result);
$fullname = $row['fullname'];

if (isset($_POST['submit_event'])) {
    // Get form data
    $event_title = mysqli_real_escape_string($connection, $_POST['event_title']);
    $event_details = mysqli_real_escape_string($connection, $_POST['event_details']);
    $category = mysqli_real_escape_string($connection, $_POST['category']);

    // Handle image uploads
    $event_img = $_FILES['event_img']['name'];
    

    // Set the target directory for image uploads
    $target_dir = "assets/images/events_img/";
    
    // Generate unique filenames and move uploaded files
    $target_file_one = $target_dir . basename($event_img);
    ;

    move_uploaded_file($_FILES["event_img"]["tmp_name"], $target_file_one);
    

    // Insert data into the database
    $query = "INSERT INTO events_tbl (event_title, event_details, category, event_img, event_date) 
              VALUES ('$event_title', '$event_details', '$category','$target_file_one', NOW())";
    
    if (mysqli_query($connection, $query)) {
        // Redirect with success status
        header("Location: events.php?status=success");
        exit();

    }else {
        echo '<script>alert("Error: ' . $stmt->error . '"); window.location.href="events.php";</script>';
    }
    $stmt->close(); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lawhill - Control Panel</title>
    <?php require('include/links.php'); ?>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="assets/images/lawhill_icon.ico">
    <link href="assets/css/main.css" rel="stylesheet">
    <!-- Include DataTables CSS and JS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.1.0/css/buttons.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.1.0/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.print.min.js"></script>
    <link href="assets/css/main.css" rel="stylesheet">
</head>
<body>
    <?php require('include/header.php'); ?>
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="form">
                            <label class="form-label">News/Event Title</label>
                            <textarea name="event_title" class="form-control" placeholder="News Title" required></textarea>
                        </div>
                        <div class="form">
                            <label class="form-label">News/Event Details</label>
                            <textarea name="event_details" class="form-control" placeholder="News Details" required></textarea>
                        </div>
                        <div class="form">
                            <label class="form-label">Select Category</label>
                            <select class="form-control" name="category">
                            <option value="" disabled selected>Select Category</option>
                                <option value="News">News</option>
                                <option value="Event">Event</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-4 ps-3 mb-3">
                                    <label class="form-label">News/Event Image One</label>
                                    <input type="file" name="event_img" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="submit_event" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-5">
    	 <div class="d-flex justify-content-between align-items-center">
    		<h6 class="mb-0 p-3"><span class="fw-bold">Hello: </span> <?php echo $fullname; ?></h6>
    		<h6 class="mb-0 p-3"><a href="dashboard.php" class="text-primary text-decoration-none">Dashboard</a> / Events</h6>
		</div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            <i class="bi bi-plus fw-bold"></i> Add Events
        </button>
        <div class="row">
            <div class="col-lg-12 col-md-8 mt-3 table-container">
                <?php
                $query = "SELECT * FROM events_tbl";
                $course_run = mysqli_query($connection, $query);
                if ($course_run) {
                    echo '<table id="news_tbl" class="table table-bordered table-hover">';
                    echo '<thead>';
                    echo '<tr>';
                    echo '<th>S.no</th>';
                    echo '<th>Images</th>';
                    echo '<th>News Title</th>';
                    echo '<th style="width: 300px;">News Details</th>';
                    echo '<th>Category</th>';
                    echo '<th>Date</th>';
                    echo '<th>Action</th>';
                    echo '</tr>';
                    echo '</thead>';
                    echo '<tbody>';
                    $counter = 1;
                    while ($row = mysqli_fetch_assoc($course_run)) {
                        $id = $row['id'];
                        $event_img = $row['event_img'];
                        $event_title = $row['event_title'];
                        $event_details = $row['event_details'];
                        $category = $row['category'];
                        $event_date = $row['event_date'];
                        echo '<tr>';
                        echo '<td>' . $counter . '</td>';
                        echo '<td><img src="' . htmlspecialchars($event_img) . '" alt="' . htmlspecialchars($event_title) . '" style="width:100px; height:auto;"></td>';
                        echo '<td>' . htmlspecialchars($event_title) . '</td>';
                        echo '<td>' . htmlspecialchars($event_details) . '</td>';
                        echo '<td>' . htmlspecialchars($category) . '</td>';
                        echo '<td>' . htmlspecialchars($event_date) . '</td>';
                        echo '<td>';
                        echo '<a href="edit_event.php?id=' . urlencode($id) . '" class="btn btn-outline-info"><i class="bi bi-pencil-square"></i></a> ';
                        echo '<a href="delete_events.php?id=' . urlencode($id) . '" class="btn btn-outline-danger" onclick="return confirm(\'Are you sure you want to delete this event?\');"><i class="bi bi-trash"></i></a>';
                        echo '</td>';
                        echo '</tr>';

                        $counter++;
                    }
                    echo '</tbody>';
                    echo '</table>';
                } else {
                    echo "Error: " . mysqli_error($connection);
                }
                ?>
            </div>
        </div>
    </div>
    

    <script>
    $(document).ready(function () {
        // Initialize DataTable with export buttons
        var table = $('#news_tbl').DataTable({
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'copy',
                    title: 'Custom Title - Copy',
                },
                {
                    extend: 'csv',
                    title: 'Custom Title - CSV',
                },
                {
                    extend: 'excel',
                    title: 'Custom Title - Excel',
                },
                {
                    extend: 'pdf',
                    title: 'Custom Title - PDF',
                },
                {
                    extend: 'print',
                    title: '', // Empty string for no title
                    customize: function (win) {
                        // Hide the action column during printing
                        $(win.document.body).find('table th:last-child, table td:last-child').css('display', 'none');
                    }
                }
            ],
            "pagingType": "full_numbers",
            "pageLength": 3, // Set the number of rows per page
        });

        // Add the search functionality
        $("#searchInput").on("keyup", function () {
            var value = $(this).val().toLowerCase();
            table.search(value).draw();
        });
    });
    </script>
    <script>
    // Check if the URL contains a status query parameter
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('status') === 'success') {
        alert('Submission successful!');
    }
    </script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script> AOS.init(); </script>
    <?php include_once 'include/scripts.php'; ?>
</body>
</html>