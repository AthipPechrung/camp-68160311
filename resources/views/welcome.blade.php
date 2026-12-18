<!DOCTYPE html>
<html lang="en">
<head>
    <title>Workshop#HTML-FORM</title>
    <link rel="stylesheet" href="asset\mystyle.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>Workshop#HTML-FORM</h1>
    <table>
        <form>
            <tr class="col">
            <!--Fname buttons-->

            <td><label for="fname">ชื่อ  &nbsp;</label></td>
            <td><input type="text" id="fname" name="fname"><br></td>
            </tr>
            <!--Lname buttons-->
            <tr>
            <td><label for="lname">สกุล &nbsp;</label></td>
            <td><input type="text" id="lname" name="lname"><br></td>
            </tr>
            <!--date buttons-->
            <tr>
            <td><label for="date">วัน/เดือน/ปีเกิด  &nbsp;</label></td>
            <td><input type="date" id="date" name="date"><br></td>
            </tr>
            <!--age buttons-->
            <tr>
            <td><label for="age">อายุ  &nbsp;</label></td>
            <td><input type="text" id="age" name="age"><br></td>
            </tr>
            <!--radio buttons-->
            <tr>
            <td><label for="gender">เพศ  &nbsp;</label></td>
            <td>
                <input type="radio" id="male" name="gender" value="male">
                <label for="male">ชาย</label>
                <input type="radio" id="female" name="gender" value="female">
                <label for="female">หญิง</label><br>
            </td>
            </tr>
            </div>
            <!--file buttons-->
            <tr>
            <td><label for="photo">รูป &nbsp;</label></td>
            <td><input type="file" id="photo" name="photo"><br></td>
            </tr>
            <!--locate buttons-->
            <tr>
            <td><label for="address">ที่อยู่</label></td>
            <td><textarea id="address" rows="6" cols="40"></textarea></td>
            </tr>
            <!--fav buttons-->
            <tr>
            <td><label for="fav">สีที่ชอบ  &nbsp;</label></td>
            <td>
            <select id="fav" name="fav">
                <option value="red">สีแดง</option>
                <option value="blue">สีน้ำเงิน</option>
                <option value="green">สีเขียว</option>
                <option value="yellow">สีเหลือง</option><br>
            </select>
            </div>
            <!--music type buttons-->
            <tr>
            <td><label for="type">แนวเพลงที่ชอบ  &nbsp;</label></td>
            <td>
            <input type="radio" id="forlife" name="type" value="forlife">
            <label for="forlife">เพื่อชีวิต</label>
            <input type="radio" id="Esan" name="type" value="Esan">
            <label for="Esan">ลูกทุ่ง</label>
            <input type="radio" id="another" name="type" value="another">
            <label for="another">อื่นๆ</label><br>
            </div>

            <!--checkbox buttons-->
            <tr>
            <td><label for="hobby">ยินยอมให้เก็บข้อมูล  &nbsp;</label></td>
            <td><input type="checkbox" id="hobby" name="hobby" value="hobby"></td>
            </tr>

            <!--reset - submit buttons-->
            <tr>
            <td colspan="2" style="text-align: center;">
            <input type="reset" value="Reset">
            <input type="submit" value="Submit">
            </td>
            </tr>


    </form>
    </table>

</body>
</html>
