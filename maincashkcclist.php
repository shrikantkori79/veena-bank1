<?php
include 'connection.php';
?>
<!DOCTYPE html>
<html>

<head>
    <title>KCC List</title>
    <meta charset="UTF-8">
    <script>
        function exportToExcel() {
            var table = document.getElementById("kccTable");

            if (!table) {
                alert("No table data to export!");
                return;
            }

            // Get table HTML
            var html = table.outerHTML;

            // Wrap it inside Excel-compatible HTML
            var excelFile =
                '<html xmlns:o="urn:schemas-microsoft-com:office:office" ' +
                'xmlns:x="urn:schemas-microsoft-com:office:excel" ' +
                'xmlns="http://www.w3.org/TR/REC-html40">' +
                '<head><meta charset="UTF-8"><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>' +
                '<x:Name>BKCC Report</x:Name>' +
                '<x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]-->' +
                '</head><body>' + html + '</body></html>';

            // Create Blob
            var blob = new Blob([excelFile], {
                type: "application/vnd.ms-excel;charset=utf-8;"
            });

            // Create download link
            var downloadLink = document.createElement("a");
            var url = URL.createObjectURL(blob);
            downloadLink.href = url;
            downloadLink.download = "KCC_Report_" + new Date().toLocaleDateString() + ".xls";

            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
            URL.revokeObjectURL(url);
        }
    </script>
</head>

<body>
    <?php
    if (!$con) {
        die("<h3 style='color:red;'>Failed to connect to MySQL: " . mysqli_connect_error() . "</h3>");
    }

    if (isset($_GET['dat']) && !empty($_GET['dat']) && isset($_GET['ref']) && !empty($_GET['ref'])) {

        $getdat = mysqli_real_escape_string($con, $_GET['dat']);
        $loapaidat = date("d-m-Y", strtotime($getdat));

        $slno = 1;
        $subtotalcre = 0;

        if($_GET['ref'] == 1){
        $sql = "SELECT accnum, cusnameng, cusnamkan, cretot, debtot 
            FROM maincashbook 
            WHERE heading='Non-Installment Loan' 
              AND heanameng = 'MEMBER BKCC'";
        }
        else if($_GET['ref'] == 2){
            $sql = "SELECT accnum, cusnameng, cusnamkan, cretot, debtot 
            FROM maincashbook 
            WHERE heading='Non-Installment Loan' 
              AND heanameng = 'Animal Husbandry'";
        }
        $result = mysqli_query($con, $sql);

        if (mysqli_num_rows($result) > 0) {

            // Export Button
            echo '<div style="text-align: right; margin-bottom: 10px;">
                <button onclick="exportToExcel()" 
                    style="background-color:#172d44; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;">
                    Export to Excel
                </button>
              </div>';

            echo "<table border='2' id='kccTable' cellpadding='5' cellspacing='0'>
                <!-- <tr style='background:#172d44; color:white;'> -->
                <tr>
                    <th>ಅ.ನಂ</th>
                    <th>ಸಾಲಗಾರನ ಹೆಸರು</th>
                    <th>ಬಿ.ಕೆ.ಸಿ.ಸಿ ಖಾತೆ ನಂ</th>
                    <th>ಸಂಘದ ಎಸ.ಬಿ ಖಾತೆ ನಂ</th>
                    <th>ಬ್ಯಾಂಕಿನ ಕೆ ಸಿ ಸಿ ಖಾತೆ ನಂ</th>
                    <th>ಸಾಲ ತುಂಬಿದ ದಿನಾಂಕ</th>
                    <th>ಸಾಲ ಬೇಡಿಕೆ ರಕಂ</th>
                    <th>ಸಂಘದ ಎಸ.ಬಿ ಖಾತೆಗೆ ಜಮಾ</th>
                </tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                $cusnamkan = $row['cusnamkan'];
                $loanum = $row['accnum'];
                $totcre = (float)$row['cretot'];

                // Fetch cusid from noninstallmentloan table
                if($_GET['ref'] == 1){
                    $sql_cusid = "SELECT cusid 
                          FROM noninstallmentloan 
                          WHERE typofloa = 'MEMBER BKCC' 
                            AND clodat = '1986-01-01' 
                            AND loanum = '$loanum' 
                          LIMIT 1";
                }
                else if($_GET['ref'] == 2){
                    $sql_cusid = "SELECT cusid 
                          FROM noninstallmentloan 
                          WHERE typofloa = 'Animal Husbandry' 
                            AND clodat = '1986-01-01' 
                            AND loanum = '$loanum' 
                          LIMIT 1";
                }
                $result_cusid = mysqli_query($con, $sql_cusid);
                $cusid = ($result_cusid && mysqli_num_rows($result_cusid) > 0)
                    ? mysqli_fetch_assoc($result_cusid)['cusid']
                    : '';

                // Fetch SB account number
                $sb_acc = '';
                $dcc_acc = '';
                if (!empty($cusid)) {
                    $sql_sb = "SELECT accnum 
                           FROM depositsbnew 
                           WHERE cusid = '$cusid' 
                             AND typofsb='SAVING ACCOUNT' 
                             AND clodat = '1986-01-01' 
                           LIMIT 1";
                    $result_sb = mysqli_query($con, $sql_sb);
                    if ($result_sb && mysqli_num_rows($result_sb) > 0) {
                        $sb_acc = mysqli_fetch_assoc($result_sb)['accnum'];
                    }

                    // Fetch DCC account number (using phone field)
                    $sql_dcc = "SELECT phonum 
                            FROM customer 
                            WHERE cusid = '$cusid' 
                            LIMIT 1";
                    $result_dcc = mysqli_query($con, $sql_dcc);
                    if ($result_dcc && mysqli_num_rows($result_dcc) > 0) {
                        $dcc_acc = mysqli_fetch_assoc($result_dcc)['phonum'];
                    }
                }

                echo "<tr>
                    <td style='text-align:center;'>{$slno}</td>
                    <td style='width:40%;'>{$cusnamkan}</td>
                    <td style='text-align:right;'>{$loanum}</td>
                    <td style='text-align:right;'>{$sb_acc}</td>
                    <td style='text-align:right;'><strong>{$dcc_acc}</strong></td>
                    <td style='text-align:center;'>{$loapaidat}</td>
                    <td style='text-align:right;'><strong>{$totcre}</strong></td>
                    <td style='text-align:right;'><strong>{$totcre}</strong></td>
                  </tr>";

                $slno++;
                $subtotalcre += $totcre;
            }

            echo "<tr style='font-weight:bold; font-size:21px; <!-- background:#f1f1f1;-->'>
                <td colspan='6' style='text-align:center;'>ಒಟ್ಟು</td>
                <td style='text-align:right;'>{$subtotalcre}</td>
                <td style='text-align:right;'>{$subtotalcre}</td>
              </tr>";
            echo "</table>";
        } else {
            if($_GET['ref'] == 1){
                echo "<h3 style='color:red;'>No records found for MEMBER BKCC.</h3>";
            }
            else if($_GET['ref'] == 2){
                echo "<h3 style='color:red;'>No records found for Animal Husbandry.</h3>";
            }
        }
    } else {
        echo "<h3 style='color:red;'>Loan Paid Date not provided.</h3>";
    }
    ?>
</body>

</html>