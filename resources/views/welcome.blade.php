<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop#HTML-FORM</title>
    <link rel="stylesheet" href="asset/mystyle.css">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>

    <div class="form-card">
        <h1 class="form-title">Workshop #HTML-FORM</h1>
        <p class="form-subtitle">กรุณากรอกข้อมูลส่วนตัวให้ครบถ้วน</p>

        <form action="#" method="post">
            <table class="form-table">
                <!-- ชื่อ -->
                <tr>
                    <td class="label-col"><label for="fname">ชื่อ</label></td>
                    <td class="input-col"><input type="text" id="fname" name="fname" placeholder="ระบุชื่อจริง"></td>
                </tr>
                <!-- สกุล -->
                <tr>
                    <td class="label-col"><label for="lname">สกุล</label></td>
                    <td class="input-col"><input type="text" id="lname" name="lname" placeholder="ระบุนามสกุล"></td>
                </tr>
                <!-- วัน/เดือน/ปีเกิด -->
                <tr>
                    <td class="label-col"><label for="date">วัน/เดือน/ปีเกิด</label></td>
                    <td class="input-col"><input type="date" id="date" name="date"></td>
                </tr>
                <!-- อายุ -->
                <tr>
                    <td class="label-col"><label for="age">อายุ</label></td>
                    <td class="input-col"><input type="number" id="age" name="age" min="1" max="120" placeholder="ระบุอายุ (ปี)"></td>
                </tr>
                <!-- เพศ -->
                <tr>
                    <td class="label-col"><label>เพศ</label></td>
                    <td class="input-col radio-group">
                        <label class="radio-label">
                            <input type="radio" id="male" name="gender" value="male"> ชาย
                        </label>
                        <label class="radio-label">
                            <input type="radio" id="female" name="gender" value="female"> หญิง
                        </label>
                    </td>
                </tr>
                <!-- รูป -->
                <tr>
                    <td class="label-col"><label for="photo">รูปถ่าย</label></td>
                    <td class="input-col"><input type="file" id="photo" name="photo" accept="image/*"></td>
                </tr>
                <!-- ที่อยู่ -->
                <tr>
                    <td class="label-col align-top"><label for="address">ที่อยู่</label></td>
                    <td class="input-col"><textarea id="address" name="address" rows="4" placeholder="ระบุที่อยู่ปัจจุบัน..."></textarea></td>
                </tr>
                <!-- สีที่ชอบ -->
                <tr>
                    <td class="label-col"><label for="fav">สีที่ชอบ</label></td>
                    <td class="input-col">
                        <select id="fav" name="fav">
                            <option value="red">สีแดง</option>
                            <option value="blue">สีน้ำเงิน</option>
                            <option value="green">สีเขียว</option>
                            <option value="yellow">สีเหลือง</option>
                        </select>
                    </td>
                </tr>
                <!-- แนวเพลงที่ชอบ -->
                <tr>
                    <td class="label-col"><label>แนวเพลงที่ชอบ</label></td>
                    <td class="input-col radio-group">
                        <label class="radio-label">
                            <input type="radio" id="forlife" name="type" value="forlife"> เพื่อชีวิต
                        </label>
                        <label class="radio-label">
                            <input type="radio" id="Esan" name="type" value="Esan"> ลูกทุ่ง
                        </label>
                        <label class="radio-label">
                            <input type="radio" id="another" name="type" value="another"> อื่นๆ
                        </label>
                    </td>
                </tr>
                <!-- ยินยอมให้เก็บข้อมูล -->
                <tr>
                    <td class="label-col"></td>
                    <td class="input-col">
                        <label class="checkbox-label">
                            <input type="checkbox" id="hobby" name="hobby" value="hobby" required>
                            <span>ยินยอมให้เก็บข้อมูลส่วนบุคคล</span>
                        </label>
                    </td>
                </tr>
                <!-- ปุ่ม Reset และ Submit -->
                <tr>
                    <td colspan="2" class="button-group">
                        <input type="reset" value="ล้างข้อมูล (Reset)" class="btn btn-reset">
                        <input type="submit" value="บันทึกข้อมูล (Submit)" class="btn btn-submit">
                    </td>
                </tr>
            </table>
        </form>
    </div>

</body>
</html>
