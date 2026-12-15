<!DOCTYPE html>
<html>

<head>
    <title>
        Workshop#HTML-FORM
    </title>
    <link rel="stylesheet" href="css/mycss.css" />
</head>

<body>
    <style>
        h1 {
            color: aqua
        }
    </style>
<<<<<<< HEAD:resources/views/welcome.blade.php
    <header><Strong>Amornthep Tepwatee</Strong></header>
    <p>Software Engineering Student</p>
    <h2>Profile</h2>
    <section>
        <h1>Bachelor of Science Program Department of Software Engineering</h1>
        <p>Burapha University, Bangsaen <strong>·</strong> Year 2 | GPA: <strong>3.8</strong> / 4</p>
    </section>
    <section>
        <h1>Contact Information</h1>
        <p>68160373@go.buu.ac.th</p>
    </section>
    <section>
        <h1>Skills</h1>
        <p>Programming, Problem Solving</p>
    </section>
    <section>
        <h1>Languages</h1>
        <p>Thai (Native), <a href="https://cert.efset.org/7W1p6u" target="_blank" rel="noopener noreferrer">English (Proficient)</a></p>
    </section>
=======
    <form action="#" method="GET">
        <table>
            <thead>
                <tr>
                    <th>
                        Column 1
                    </th>
                    <th>
                        Column 2
                    </th>
                </tr>
            </thead>
            <tr>
                <td>
                    ชื่อ
                </td>
                <td>
                    <input type="text" id="name">
                </td>
            </tr>
            <tr>
                <td>
                    สกุล
                </td>
                <td>
                    <input type="text" id="family name">
                </td>
            </tr>
            <tr>
                <td>
                    วัน/เดือน/ปีเกิด
                </td>
                <td>
                    <input type="date" id="date">
                </td>
            </tr>
            <tr>
                <td>
                    อายุ
                </td>
                <td>
                    <input type="number" id="age">
                </td>
            </tr>
            <tr>
                <td>
                    เพศ
                </td>
                <td>
                    <input type="radio" id="male" name="gender" value="male">
                    <label for="male">ชาย</label><br>
                    <input type="radio" id="female" name="gender" value="female">
                    <label for="female">หญิง</label><br>
                </td>
            </tr>
            <tr>
                <td>
                    รูป
                </td>
                <td>
                    <input type="file" id="myfile" name="myfile">
                </td>
            </tr>
            <tr>
                <td>
                    ที่อยู่
                </td>
                <td>
                    <textarea rows="4" cols="40"></textarea>
                </td>
            </tr>

            <tr>
                <td>
                    สีที่ชอบ
                </td>
                <td>
                    <input type="color">
                    <select id="favorite color" name="color" size="1">

                        <option value="red">สีแดง</option>
                        <option value="green">สีเขียว</option>
                        <option value="blue">สีฟ้า</option>
                        <option value="yellow">สีเหลือง</option>

                    </select>
                </td>
            </tr>
            <tr>
                <td>
                    แนวเพลงที่ชอบ
                </td>
                <td>
                    <input type="radio" name="favorite songs" value="life">
                    <label for="male">เพื่อชีวิต</label><br>
                    <input type="radio" name="favorite songs" value="urban">
                    <label for="female">ลูกทุ่ง</label><br>
                    <input type="radio" name="favorite songs" value="other">
                    <label for="female">อื่นๆ</label><br>
                </td>
            </tr>
            <tr>
                <td>
                    <input type="checkbox" name="accept" value="accept">
                    <label for="accept">ยินยอม ให้เก็บข้อมูล</label><br>
                </td>
            </tr>
            <tr>
                <td>
                    <button type="reset">Reset</button>
                </td>
                <td>
                    <button type="submit">Submit</button><br>

                </td>
            </tr>
>>>>>>> 436e93d (form):68160373/resources/views/welcome.blade.php


        </table>
    </form>
</body>

</html>
