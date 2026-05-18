<?php 
session_start();
require_once "../classes.php";

$userdata = $_SESSION['user_data'];
if(!$_SESSION) {
    header('location: /btcms/login.php');
    exit;
}

$case_resolution = new CaseResolutions();
if($_GET) {
    $id = $_GET['id'];
    $report = $case_resolution->getCaseResolution($id);
}
?>
<!DOCTYPE html>

<html>

  <head>

    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <link rel="icon" type="image/png" href="{{url('public/logo', $logo)}}" />

    <title>Case Resolution</title>

    <meta name="description" content="">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="robots" content="all,follow">

    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <style type="text/css">

        * {
            font-size: 14px;
            font-family: 'Ubuntu', sans-serif;
            text-transform: capitalize;
            margin: 0px;
        }
        
        .btn {

            padding: 7px 10px;

            text-decoration: none;

            border: none;

            display: block;

            text-align: center;

            margin: 7px;

            cursor:pointer;

        }



        .btn-info {

            background-color: #999;

            color: #FFF;

        }



        .btn-primary {

            background-color: #6449e7;

            color: #FFF;

            width: 100%;

        }

        .btn-secondary {
            width: 100%;
        }

        td,

        th,

        tr,

        table {

            border-collapse: collapse;

        }

        tr.bordered {
            border-top: 1px dotted #ddd;
            border-bottom: 1px dotted #ddd;
        }

        table {width: 100%;}

        tfoot tr th:first-child {text-align: left;}



        .centered {

            text-align: center;

            align-content: center;

            margin-top: 20px;

        }

        small{font-size:11px;}

        .sales-heading {
            display: flex;
            flex-flow: row wrap;
            justify-content: space-between;
        }

        .receipt-footer p:first-child {
            font-weight: bold;
        }

        h1.store_name {
            font-size: 1.5em;
        }

        hr {
            border: 1px solid;
            margin: 5px 0px;
        }

        .text-left {
            text-align: left !important;
        }

        p {
            margin: 0 !important;
            padding: 0 !important;
        }
        table tr, td {
            border: 0px !important;
        }
        .text-left {
            text-align: left !important;
        }
        .text-right {
            text-align: right !important;
        }
        .lupon-text {
            font-weight: bold;
            text-transform: uppercase; !important;
        }
        .container {
            max-width: 100%;
        }
        .center {
            display: flex;
            justify-content: center;
        }
        .right {
            display: flex;
            justify-content: end;
        }
        .left {
            display: flex;
            justify-content: start;
        }




        @media print {

            * {

                font-size:12px;

                line-height: 20px;

            }

            td,th {padding: 5px 0;}

            .hidden-print {

                display: none !important;

            }

            @page { margin: 1.5cm 0.5cm 0.5cm; }

            @page:first { margin-top: 0.5cm; }

            tbody::after {

                content: ''; display: block;

                /*page-break-after: always;*/

                page-break-inside: avoid;

                page-break-before: avoid;        

            }

        }

    </style>

  </head>

<body>



<div style="max-width:400px;margin:0 auto">

    <div class="hidden-print">

        <table>

            <tr>

                <td><a href="/btcms/barangay-captain/case-resolutions.php" class="btn btn-info"><i class="fa fa-arrow-left"></i> Back</a> </td>

                <td><button onclick="window.print();" class="btn btn-secondary"><i class="dripicons-print"></i> Print</button></td>

            </tr>

        </table>

        <br>

    </div>
</div>
<div class="data">
    <div class="container">
        <div class="row">
            <table class="table">
                <tr>
                    <td colspan="5">
                        <div class="center">
                            <div class="text-center">
                                <img class="img-responsive mb-2" width="150px" src="../images/logo.png" />
                                <h4>Republic of the Philippes</h4>
                                <p>Province of Negros Oriental</p>
                                <p class="text-uppercase">Municipality of Dumaguete</p>
                                <p>Barangay Talay</p>
                                <br/>
                                <p class="lupon-text"><strong>OFFICE OF THE SANGGUNIANG BARANGAY</strong></p>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="5">
                        <div class="center" style="width: 60%; margin: 0 auto;">
                            <div style="text-align: left;">
                                <p class="text-uppercase">Excerpt from the minutes of the regular session of the sangguniang barangay of talay at the barangay hall on <?php echo date('F d, Y') ?>.</p>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="5">
                        <div class="left" style="width: 60%; margin: 0 auto;">
                            <div>
                                <p>Present:</p>
                                <div>
                                    <?php $officials = explode(',', $report['officials']); 
                                        if(count($officials) > 1):  foreach($officials as $o):
                                    ?>
                                    <p>
                                        <span><?php $official = $case_resolution->getOfficalById($o);
                                          echo 'Hon. '.$official['first_name'].' '.$official['last_name'].': ';
                                    ?></span>
                                    <span><?php $official = $case_resolution->getOfficalById($o);
                                          if($official['type'] == 1) {
                                            echo 'Punong Barangay/Presiding Officier';
                                          } else {
                                            echo 'Barangay Kagawad';
                                          }
                                    ?></span>
                                    </p>
                                    <?php endforeach; else: ?>
                                    <p>
                                        <span><?php $official = $case_resolution->getOfficalById($o);
                                          echo 'Hon. '.$official['first_name'].' '.$official['last_name'].': ';
                                    ?></span>
                                    <span><?php $official = $case_resolution->getOfficalById($o);
                                          if($official['type'] == 1) {
                                            echo 'Punong Barangay/Presiding Officier';
                                          } else {
                                            echo 'Barangay Kagawad';
                                          }
                                    ?></span>
                                    </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="5">
                        <div class="left" style="width: 60%; margin: 0 auto;">
                            <div>
                                <p>Absent:</p>
                                <div>
                                    None
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="5">
                        <div class="center" style="width: 60%; margin: 0 auto;">
                            <div style="text-align: left;">
                                <p>Resolution: <?php echo $report['case_resolution_id']; ?></p>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="5" class="text-center">
                       <h4 class="text-uppercase"><?php echo $report['resolution']; ?></h4>
                    </td>
                </tr>
            </table>
        </div>
    </div>

</div>



<script type="text/javascript">

    localStorage.clear();

    function auto_print() {     

        //window.print()

    }

    setTimeout(auto_print, 1000);

</script>



</body>

</html>

