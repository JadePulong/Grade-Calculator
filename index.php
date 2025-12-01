<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"  href="grade.css?<?php echo time()?>">
    <title>GRADE CALCULATOR</title>
</head>
<body>
    <div id="titleContainer">
        <h1 id="title">K-12 GRADE CALCULATOR</h1>
        <button id="start">START</button></div>
    </div>

    <div id="container">
        <div id="header"><h1 id='headerTitle'>K-12 GRADE CALCULATOR</h1></div>
        <div class="main">
            <form action="seeGrade.php" target="_blank" method="POST" class="gradeInput">
                <div class="subjects">
                    <h1>FILIPINO</h1>
                    <div class="gradeInputDiv">
                        <input value=0 placeholder='0' type="text" name="fQuarOne" default>
                        <input value=0 placeholder='0' type="text" name="fQuarTwo">
                        <input value=0 placeholder='0' type="text" name="fQuarTri">
                        <input value=0 placeholder='0' type="text" name="fQuarFour">
                    </div>
                </div>

                <div  class="subjects">
                    <h1>ENGLISH</h1>
                    <div class="gradeInputDiv">
                        <input value=0 placeholder='0' type="text" name="eQuarOne">
                        <input value=0 placeholder='0' type="text" name="eQuarTwo">
                        <input value=0 placeholder='0' type="text" name="eQuarTri">
                        <input value=0 placeholder='0' type="text" name="eQuarFour">
                    </div>
                </div>

                <div class="subjects">
                    <h1>MATHEMATICS</h1>
                    <div class="gradeInputDiv">
                        <input value=0 placeholder='0' type="text" name="mQuarOne">
                        <input value=0 placeholder='0' type="text" name="mQuarTwo">
                        <input value=0 placeholder='0' type="text" name="mQuarTri">
                        <input value=0 placeholder='0' type="text" name="mQuarFour">
                    </div>
                </div>

                <div class="subjects">
                    <h1>SCIENCE</h1>
                    <div class="gradeInputDiv">
                        <input value=0 placeholder='0' type="text" name="sQuarOne">
                        <input value=0 placeholder='0' type="text" name="sQuarTwo">
                        <input value=0 placeholder='0' type="text" name="sQuarTri">
                        <input value=0 placeholder='0' type="text" name="sQuarFour">
                    </div>
                </div>

                <div class="subjects">
                    <h1>ARALING PANLIPUNAN</h1>
                    <div class="gradeInputDiv">
                        <input value=0 placeholder='0' type="text" name="apQuarOne">
                        <input value=0 placeholder='0' type="text" name="apQuarTwo">
                        <input value=0 placeholder='0' type="text" name="apQuarTri">
                        <input value=0 placeholder='0' type="text" name="apQuarFour">
                    </div>
                </div>

                <div class="subjects">
                    <h1>EDUCATION SA PAGPAPAKATAO</h1>
                    <div class="gradeInputDiv">
                        <input value=0 placeholder='0' type="text" name="espQuarOne">
                        <input value=0 placeholder='0' type="text" name="espQuarTwo">
                        <input value=0 placeholder='0' type="text" name="espQuarTri">
                        <input value=0 placeholder='0' type="text" name="espQuarFour">
                    </div>
                </div>

                <div class="subjects">
                    <h1>TLE</h1>
                    <div class="gradeInputDiv">
                        <input value=0 placeholder='0' type="text" name="tleQuarOne">
                        <input value=0 placeholder='0' type="text" name="tleQuarTwo">
                        <input value=0 placeholder='0' type="text" name="tleQuarTri">
                        <input value=0 placeholder='0' type="text" name="tleQuarFour">
                    </div>
                </div>

                <div  class="subjects">
                    <h1>MAPEH (TOTAL)</h1>
                    <div class="gradeInputDiv">
                        <input value=0 placeholder='0' type="text" name="mphQuarOne">
                        <input value=0 placeholder='0' type="text" name="mphQuarTwo">
                        <input value=0 placeholder='0' type="text" name="mphQuarTri">
                        <input value=0 placeholder='0' type="text" name="mphQuarFour">
                    </div>
                </div>

                <div class="submitButton">
                    <input type="submit" value="SEE AVERAGE">
                </div>
            </form>
        </div>
    </div>
    <script src="grade.js?<?php echo time()?>"></script>
</body>
</html>
