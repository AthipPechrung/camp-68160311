
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Resume</title>

    <style>

        /* ------ ตั้งค่าพื้นฐาน ------ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #eeeeee;
            display: flex;
            justify-content: center;
            padding: 30px 10px;
        }

        /* ------ กล่อง Resume หลัก ------ */
        .resume {
            width: 800px;
            min-height: 1000px;
            background-color: white;
            display: grid;
            grid-template-columns: 35% 65%;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        /* ------ ฝั่งซ้าย ------ */
        .left {
            background-color: #444444;
            color: white;
            padding: 25px 20px;
        }

        /* ------ รูปโปรไฟล์ ------ */
        .profile-img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            object-position: center 30%;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        /* ------ หัวข้อฝั่งซ้าย ------ */
        .left h3 {
            background-color: #382f32;
            padding: 8px;
            font-size: 16px;
            margin: 20px -20px 12px;
            padding-left: 20px;
        }

        .left p,
        .left li {
            font-size: 12px;
            line-height: 1.8;
        }

        .left ul {
            padding-left: 18px;
        }

        /* ------ ฝั่งขวา ------ */
        .right {
            padding: 30px 20px;
            color: #333333;
        }

        /* ------ ชื่อและตำแหน่ง ------ */
        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 30px;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .header h2 {
            background-color: #382f32;
            color: white;
            display: inline-block;
            font-size: 15px;
            padding: 6px 18px;
        }

        /* ------ กล่องเนื้อหา ------ */
        .section {
            border: 2px solid #444444;
            padding: 15px;
            margin-bottom: 25px;
        }

        .section h3 {
            background-color: #382f32;
            color: white;
            padding: 8px 15px;
            font-size: 16px;
            margin-top: -25px;
            margin-bottom: 15px;
            width: 75%;
            margin-left: -15px;
        }

        .section p {
            font-size: 12px;
            line-height: 1.8;
        }

        /* ------ ข้อมูลติดต่อฝั่งขวา ------ */
        .contact-info p {
            font-size: 12px;
            line-height: 1.9;
            overflow-wrap: anywhere;
        }

        /* ------ เส้นแบ่งประสบการณ์ ------ */
        .experience-item {
            border-left: 2px solid #444444;
            padding-left: 15px;
            margin-left: 5px;
            margin-bottom: 18px;
            position: relative;
        }

        .experience-item::before {
            content: "";
            width: 9px;
            height: 9px;
            background-color: #333333;
            border-radius: 50%;
            position: absolute;
            left: -5.5px;
            top: 4px;
        }

        .experience-item h4 {
            font-size: 13px;
            margin-bottom: 5px;
        }

        .experience-item p,
        .experience-item li {
            font-size: 11px;
            line-height: 1.7;
        }

        /* ------ แสดงผลบนมือถือ ------ */
        @media (max-width: 600px) {

            body {
                padding: 0;
            }

            .resume {
                width: 100%;
                grid-template-columns: 1fr;
            }

            .left {
                padding: 25px;
            }

            .profile-img {
                width: 180px;
                height: 200px;
                display: block;
                margin: 0 auto 20px;
            }

            .right {
                padding: 25px;
            }

            .header h1 {
                font-size: 26px;
            }

        }

    </style>
</head>

<body>

    <div class="resume">

        <!-- ================= ฝั่งซ้าย ================= -->
        <div class="left">

            <!-- ------ รูปโปรไฟล์ ------ -->
            <img src="profile.jpg"
                 alt="My Profile"
                 class="profile-img">


            <!-- ------ CONTACT ข้อมูลติดต่อ ------ -->
            <h3>CONTACT</h3>

            <p>
                <b>Phone</b><br>
                <!-- เบอร์โทรศัพท์ -->
                0626784488
            </p>

            <br>

            <p>
                <b>Email</b><br>
                <!-- อีเมล -->
                bank.0626784488@gmail.com
            </p>

            <br>

            <p>
                <b>Instagram</b><br>
                <!-- Instagram -->
                bbxxkk._
            </p>

            <br>

            <p>
                <b>Address</b><br>
                <!-- ที่อยู่ -->
                144 ม.12 ต.ดงละคร
                อ.เมือง จ.นครนายก 26000
            </p>


            <!-- ------ EDUCATION ประวัติการศึกษา ------ -->
            <h3>EDUCATION</h3>

            <p>
                <!-- ชื่อสาขา -->
                <b>วิศวกรรมซอฟต์แวร์</b>
                <br>

                <!-- คณะ -->
                วิทยาการสารสนเทศ

                <br>

                <!-- ชื่อมหาวิทยาลัย -->
                มหาวิทยาลัยบูรพา

                <br>

                <!-- ปีการศึกษา -->
                2025 - 2029
            </p>


            <!-- ------ HOBBIES งานอดิเรก ------ -->
            <h3>HOBBIES</h3>

            <ul>
                <!-- งานอดิเรกข้อ 1 -->
                <li>ดูหนัง</li>

                <!-- งานอดิเรกข้อ 2 -->
                <li>ฟังเพลง</li>

                <!-- งานอดิเรกข้อ 3 -->
                <li>เขียนโปรแกรม</li>

                <!-- งานอดิเรกข้อ 4 -->
                <li>เล่นเกม</li>
            </ul>


        </div>


        <!-- ================= ฝั่งขวา ================= -->
        <div class="right">


            <!-- ------ ชื่อและตำแหน่ง ------ -->
            <div class="header">

                <!-- ชื่อ-นามสกุล -->
                <h1>ATHIP PECHRUNG</h1>

                <!-- ตำแหน่ง -->
                <h2>SOFTWARE ENGINEERING STUDENT</h2>

            </div>


            <!-- ------ ABOUT ME เกี่ยวกับฉัน ------ -->
            <div class="section">

                <h3>ABOUT ME</h3>

                <p>
                    <!-- เขียนแนะนำตัวเองตรงนี้ -->

                    <!-- ------ แก้ไขข้อความแนะนำตัวเองตรงนี้ ------ -->

                    I am a Software Engineering student interested
                    in programming, technology and software development.
                    I enjoy learning new skills and improving my
                    programming abilities.
                </p>

            </div>


            <!-- ------ EXPERIENCE ประสบการณ์ ------ -->
            <div class="section">

                <h3>EXPERIENCE</h3>

                <!-- ประสบการณ์ที่ 1 -->
                <div class="experience-item">

                    <!-- ปี -->
                    <p>2025 - Present</p>

                    <!-- ตำแหน่ง -->
                    <h4>STUDENT</h4>

                    <!-- สถานที่ -->
                    <p>Burapha University</p>

                    <ul>
                        <!-- รายละเอียด -->
                        <li>Studying Software Engineering.</li>
                        <li>Learning programming and software development.</li>
                    </ul>

                </div>


                <!-- ประสบการณ์ที่ 2 -->
                <div class="experience-item">

                    <!-- ปี -->
                    <p>2025 - Present</p>

                    <!-- ชื่อโปรเจกต์ -->
                    <h4>PERSONAL PROJECTS</h4>

                    <p>
                        <!-- รายละเอียดโปรเจกต์ -->
                        Learning and developing personal programming projects.
                    </p>

                </div>

            </div>


            <!-- ------ SKILLS พื้นที่เพิ่มข้อมูลภายหลัง ------ -->
            <!-- ------ สามารถเพิ่มหัวข้อความสามารถพิเศษตรงนี้ได้ ------ -->


        </div>

    </div>

</body>
</html>
