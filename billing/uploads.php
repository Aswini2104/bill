<?php

$shop = $_POST['shop'];
$address = $_POST['address'];
$bill_no = $_POST['bill_no'];
$date = $_POST['date'];
$customer = $_POST['customer'];
$customer_address = $_POST['customer_address'];
?>


   <style>
        body{
            font-family:Arial;
        }
        .bill-box{
            width:100%;
            margin:auto;
            border:1px solid #ccc;
            padding:30px;
        }
        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }
        table,th,td{
            border:1px solid gray;
        }
        th,td{
            padding:10px;
        }
        h1{
            text-align:right;
            color:gray;
        }
    </style>

<div class="bill-box">
    <h1>Billing</h1>
    <table>
        <tr>
            <td width="50%">
                <h3><?php echo $shop; ?></h3>
                <p>
                    <?php echo $address; ?>
                </p>
            </td>
            <td>
                <table>
                    <tr>
                        <th>Bill No</th>
                        <th>Date</th>
                    </tr>
                    <tr>
                        <td><?php echo $bill_no; ?></td>
                        <td><?php echo $date; ?></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <br>
    <h3>BILL TO</h3>
    <p>
        <?php echo $customer; ?><br>
        <?php echo $customer_address; ?>
    </p>
    <table>
        <tr>
            <th>Product</th>
            <th>Amount</th>
        </tr>
        <?php
        $total = 0;
        for($i = 0; $i < count($_POST['product']); $i++)
        {
            $desc = $_POST['product'][$i];
            $amt = $_POST['amount'][$i];
            $total += $amt;
            echo "
            <tr>
                <td>$desc</td>
                <td>₹ $amt</td>
            </tr>
            ";
        }
        ?>
        <tr>
            <td align="right">
                <b>TOTAL</b>
            </td>
            <td>
                <b>₹ <?php echo $total; ?></b>
            </td>
        </tr>
    </table>
    <br><br>
    <center>
        Thank you for your business!
    </center>
</div>
