<?php
    $qOneAvrg = ((integer)$_POST['fQuarOne'] + (integer)$_POST['eQuarOne'] + (integer)$_POST['mQuarOne'] + (integer)$_POST['sQuarOne'] + (integer)$_POST['apQuarOne'] + (integer)$_POST['espQuarOne'] + (integer)$_POST['tleQuarOne'] + (integer)$_POST['mphQuarOne']) / 8;
    $qTwoAvrg = ((integer)$_POST['fQuarTwo'] + (integer)$_POST['eQuarTwo'] + (integer)$_POST['mQuarTwo'] + (integer)$_POST['sQuarTwo'] + (integer)$_POST['apQuarTwo'] + (integer)$_POST['espQuarTwo'] + (integer)$_POST['tleQuarTwo'] + (integer)$_POST['mphQuarTwo']) / 8;
    $qTriAvrg = ((integer)$_POST['fQuarTri'] + (integer)$_POST['eQuarTri'] + (integer)$_POST['mQuarTri'] + (integer)$_POST['sQuarTri'] + (integer)$_POST['apQuarTri'] + (integer)$_POST['espQuarTri'] + (integer)$_POST['tleQuarTri'] + (integer)$_POST['mphQuarTri']) / 8;
    $qFourAvrg = ((integer)$_POST['fQuarFour'] + (integer)$_POST['eQuarFour'] + (integer)$_POST['mQuarFour'] + (integer)$_POST['sQuarFour'] + (integer)$_POST['apQuarFour'] + (integer)$_POST['espQuarFour'] + (integer)$_POST['tleQuarFour'] + (integer)$_POST['mphQuarFour']) / 8;
    $totalAverage = ($qOneAvrg + $qTwoAvrg + $qTriAvrg + $qFourAvrg) / 4;

    
    
    function remarkIdentifier($grade){
        if ($grade >= 90){
            $remark = "OUTSTANDING";
        }
        
        elseif ($grade< 90 && $grade>= 85){
            $remark = "VERY\nSATISFACTORY";
        }
        
        elseif ($grade< 85 && $grade>= 80){
            $remark = "SATISFACTORY";
        }

        elseif ($grade< 80 && $grade>= 75){
            $remark = "FAIRLY\nSATISFACTORY";
        }

        else {
            $remark = "DID NOT\nMEET EXPECTATION";
        }

        return $remark;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GRADES</title>
    <style>
        *{
            box-sizing: border-box;
            font-family: arial;
            color: white;
        }

        body{
            width: 100vw;
            max-width: 100%;
            height: 100%;
            background-color: rgb(224, 224, 182);
            margin: 0;
        }

        .averageScreen{
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80%;
            height: 500px;
            display: flex;
            flex-direction: row;
        }

        .totalAverage{
            width: 40%;
            background-color: rgb(20, 18, 53);
            display: flex;
            flex-direction: column;
            justify-content: space-evenly;
            align-items: center;
            text-align: center;
        }

        .totalAverage div{
            width: 200px;
            height: 200px;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: rgba(9, 8, 26, 1);
        }

        .otherAverage{
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 5%;
            row-gap: 5%;
        }

        .quarterly{
            background-color: rgb(20, 18, 53);
            height: 100%;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-evenly;
            padding: 5px;
        }

        .quarterly h1{
            width: 100%;
            text-align: center;
        }

        .quarterly div{
            width: 100px;
            height: 150px;
            display: flex;
            flex-direction: column;
        }

        .quarterly div{
            width: 100px;
            height: 300px;
            display: flex;
            flex-direction: column;
        }

        .quarterly div h1{
            font-size: 1em;
            text-align: center;
        }

        .quarterly div div{
            width: 100px;
            height: 100px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            background-color: rgba(9, 8, 26, 1);
        }
    </style>
</head>
<body>
    <div class="main">
        <div class="averageScreen">
            <div class="totalAverage">
                <h1>TOTAL AVERAGE</h1>
                <div><h1><?php echo $totalAverage ?></h1></div>
                <h1><?php echo remarkIdentifier($totalAverage) ?></h1>
            </div>
            <div class="otherAverage">
                <div class="quarterly">
                    <h1>AVERAGE PER QUARTER</h1>
                    <div><h1>1ST QUARTER</h1><div><h1><?php echo $qOneAvrg ?></h1></div><h1><?php echo remarkIdentifier($qOneAvrg) ?></h1></div>
                    <div><h1>2ND QUARTER</h1><div><h1><?php echo $qTwoAvrg ?></h1></div><h1><?php echo remarkIdentifier($qTwoAvrg) ?></h1></div>
                    <div><h1>3RD QUARTER</h1><div><h1><?php echo $qTriAvrg ?></h1></div><h1><?php echo remarkIdentifier($qTriAvrg) ?></h1></div>
                    <div><h1>4TH QUARTER</h1><div><h1><?php echo $qFourAvrg ?></h1></div><h1><?php echo remarkIdentifier($qFourAvrg) ?></h1></div>             
                </div>
            </div>
        </div>
    </div>
</body>
</html>