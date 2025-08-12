<?php require('../config/autoload.php'); ?>
<?php
$dao = new DataAccess();
include('header.php');

// Default condition
$queryCondition = '1=1';

if (isset($_POST["btn_insert"])) {
    $fromDate = $_POST['fdate'];
    $toDate = $_POST['tdate'];

    if ($fromDate && $toDate) {
        $queryCondition = 'cur_date >= "' . $fromDate . '" AND cur_date <= "' . $toDate . '"';
    }
}

$config = [
    'write_off_request_id' => true,
    'hiddenfields' => [],
    'actions_td' => false,
];

$join = [];
$actions = null;
$fields = ['write_off_request_id', 'acc_no', 'cust_name', 'write_off_request_status'];



$users = $dao->selectAsTable($fields, 'write_off_request_table as s', $queryCondition ?: '1=1', $join, $actions, $config);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Write Off Request Report</title>
    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- jsPDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.26/jspdf.plugin.autotable.min.js"></script>
</head>

<body>
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white">
                <h4><i class="bi bi-calendar-week"></i>Write Off Request Report</h4>
            </div>
            <div class="card-body">
                <form method="POST" class="mb-4">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="fdate" class="form-label"><i class="bi bi-calendar-range"></i> From Date</label>
                            <input type="date" name="fdate" id="fdate" class="form-control" />
                        </div>
                        <div class="col-md-6">
                            <label for="tdate" class="form-label"><i class="bi bi-calendar-range"></i> To Date</label>
                            <input type="date" name="tdate" id="tdate" class="form-control" />
                        </div>
                    </div>
                    <div class="d-flex gap-3">
                        <button type="submit" name="btn_insert" class="btn btn-success">
                            <i class="bi bi-search"></i> Submit
                        </button>
                        <button type="reset" class="btn btn-danger">
                            <i class="bi bi-x-circle"></i> Cancel
                        </button>
                    </div>
                </form>

                <!-- Search & Export -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <input type="text" id="searchInput" class="form-control" placeholder="Search..."
                            onkeyup="searchTable()" />
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-outline-primary me-2" onclick="downloadPDF()">
                            <i class="bi bi-file-earmark-pdf"></i> PDF
                        </button>
                        <button class="btn btn-outline-success" onclick="downloadCSV()">
                            <i class="bi bi-file-earmark-spreadsheet"></i> CSV
                        </button>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table id="dataTable" class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Write Off Request ID</th>
                                <th>Account Number</th>
                                <th>Customer Name</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $data = $dao->getData($fields, 'write_off_request_table', $queryCondition . ' ORDER BY write_off_request_id ASC');
                            if ($data) {
                                $i = 1;
                                foreach ($data as $row) {
                                    echo "<tr>";
                                    echo "<td>{$i}</td>";
                                    echo "<td>{$row['write_off_request_id']}</td>";
                                    echo "<td>{$row['acc_no']}</td>";
                                    echo "<td>{$row['cust_name']}</td>";

                                    $status = $row['write_off_request_status'];
                                    switch ($status) {
                                        case 0:
                                            $statusText = '<span class="badge bg-warning text-dark">Branch Requested</span>';
                                            break;
                                        case 1:
                                            $statusText = '<span class="badge bg-info text-dark">Branch Recommended</span>';
                                            break;
                                        case 2:
                                            $statusText = '<span class="badge bg-info text-dark">Zone Recommended</span>';
                                            break;
                                        case 3:
                                            $statusText = '<span class="badge bg-success">LCRD Approved</span>';
                                        case 4:
                                            $statusText = '<span class="badge bg-success">Drafted</span>';
                                            break;
                                        case 11:
                                            $statusText = '<span class="badge bg-primary">Branch Clarification</span>';
                                            break;
                                        case 12:
                                            $statusText = '<span class="badge bg-primary">Zone Clarification</span>';
                                            break;
                                        case 13:
                                            $statusText = '<span class="badge bg-danger">LCRD Clarification</span>';
                                            break;
                                        case 14:
                                            $statusText = '<span class="badge bg-danger">Rejected</span>';
                                            break;    
                                        default:
                                            $statusText = '<span class="badge bg-dark">Unknown</span>';
                                    }

                                    echo "<td>$statusText</td>";



                                    echo "<td>
                        <a href='report3_1.php?id={$row['write_off_request_id']}' class='btn btn-sm btn-info'>
                            <i class='bi bi-eye'></i> View
                        </a>
                      </td>";
                                    echo "</tr>";
                                    $i++;
                                }
                            }
                            ?>
                        </tbody>
                    </table>

                </div>

                <!-- Pagination -->
                <nav>
                    <ul class="pagination justify-content-center" id="pagination"></ul>
                </nav>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // SEARCH FUNCTION
        function searchTable() {
            const input = document.getElementById("searchInput").value.toUpperCase();
            const rows = document.querySelectorAll("#dataTable tbody tr");
            rows.forEach(row => {
                let match = false;
                row.querySelectorAll("td").forEach(cell => {
                    if (cell && cell.textContent.toUpperCase().includes(input)) {
                        match = true;
                    }
                });
                row.style.display = match ? "" : "none";
            });
        }

        // PDF EXPORT
        function downloadPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            doc.text("Auction Data Capture Report", 10, 10);
            doc.autoTable({ html: "#dataTable" });
            doc.save("Report_Details.pdf");
        }

        // CSV EXPORT
        function downloadCSV() {
            const rows = Array.from(document.querySelectorAll("table tr"));
            const csv = rows.map(row => {
                const cells = row.querySelectorAll("td, th");
                return Array.from(cells).map(cell => `"${cell.innerText}"`).join(",");
            }).join("\n");

            const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
            const link = document.createElement("a");
            link.setAttribute("href", URL.createObjectURL(blob));
            link.setAttribute("download", "Report_Details.csv");
            link.click();
        }

        // PAGINATION
        document.addEventListener("DOMContentLoaded", () => {
            const rowsPerPage = 5;
            const table = document.getElementById("dataTable");
            const rows = table.querySelectorAll("tbody tr");
            const totalPages = Math.ceil(rows.length / rowsPerPage);
            const pagination = document.getElementById("pagination");

            function showPage(page) {
                rows.forEach((row, i) => {
                    row.style.display = (i >= (page - 1) * rowsPerPage && i < page * rowsPerPage) ? "" : "none";
                });
            }

            function buildPagination() {
                pagination.innerHTML = "";
                for (let i = 1; i <= totalPages; i++) {
                    const li = document.createElement("li");
                    li.className = "page-item";
                    li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
                    li.addEventListener("click", (e) => {
                        e.preventDefault();
                        showPage(i);
                        document.querySelectorAll("#pagination .page-item").forEach(p => p.classList.remove("active"));
                        li.classList.add("active");
                    });
                    pagination.appendChild(li);
                }
                pagination.querySelector("li").classList.add("active");
            }

            if (rows.length > 0) {
                buildPagination();
                showPage(1);
            }
        });
    </script>
</body>

</html>