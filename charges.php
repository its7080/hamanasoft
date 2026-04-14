<?php include('header.php'); ?>

<!-- ======= Breadcrumbs ======= -->
<div class="breadcrumbs">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center">
            <h2>Standard Charges</h2>
            <ol>
                <li><a href="index.php">Home</a></li>
                <li>Standard Charges</li>
            </ol>
        </div>

    </div>
</div><!-- End Breadcrumbs -->

<div class="container mt-4">
    <?php
    // Establish a MySQL connection (Assuming you've already done this)
    $conn = new mysqli("sql211.infinityfree.com", "if0_40072393", "SYgzkTc1nP", "if0_40072393_innvasoft");
    // $conn = new mysqli("localhost", "root", "", "innvasoft");


    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Fetch unique particulars_header_name for dropdown
    $headers_result = $conn->query("SELECT DISTINCT particulars_header_name FROM particulars_header");
    
    if ($headers_result->num_rows > 0) {
        echo '<form action="" method="get">';
        echo '<div class="form-group">';
        echo '<label for="headerFilter" class="font-weight-bold">Filter by Operations:</label>';
        echo '<select class="form-control" id="headerFilter" name="headerFilter">';
        echo '<option value="all" selected>Show All</option>';

        while ($header_row = $headers_result->fetch_assoc()) {
            echo '<option value="' . $header_row["particulars_header_name"] . '">' . $header_row["particulars_header_name"] . '</option>';
        }

        echo '</select>';
        echo '<button type="submit" class="btn btn-primary mt-2">Filter</button>';
        echo '</div>';
        echo '</form>';
    }

    // Filter logic
    $filter_condition = "";

    if (isset($_GET['headerFilter']) && $_GET['headerFilter'] !== 'all') {
        $selected_header = $conn->real_escape_string($_GET['headerFilter']);
        $filter_condition = " WHERE ph.particulars_header_name = '$selected_header'";
    }

    // Fetch particulars data
    $result = $conn->query("SELECT ph.particulars_header_name, p.particulars_name, p.particulars_charges 
                            FROM particulars_header ph
                            JOIN particulars p ON ph.particulars_header_id = p.particulars_header_id" . $filter_condition);

    if ($result->num_rows > 0) {
        echo '<div class="table-responsive">';
        echo '<table class="table table-bordered table-striped">';
        echo '<thead class="thead-dark"><tr><th>Operations</th><th>Particulars</th><th>Charges</th></tr></thead>';
        echo '<tbody>';

        while ($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . $row["particulars_header_name"] . '</td>';
            echo '<td>' . $row["particulars_name"] . '</td>';
            echo '<td>' . $row["particulars_charges"] . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
        echo '</div>';
    } else {
        echo '<div class="alert alert-warning mt-4">No data found.</div>';
    }

    // Close the connection
    $conn->close();
    ?>
</div>
<div class="container mt-5">
    <!-- Your existing code goes here -->

    <!-- Offer Footnote -->
    <div class="alert alert-info mt-5">
        <p class="mb-0">
            We are providing a special rate of A.M.C for Hooghly and Howrah customers.
            For inquiries and more details, please call on the below numbers.
        </p>
    </div>
</div>

<?php include('footer.php'); ?>