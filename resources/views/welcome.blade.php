<!DOCTYPE html>
<html>

<head>
    <title>Workshop#HTML-FORM</title>
    <link rel="stylesheet" href="css/mycss.css" />

    <!-- 1. Put Google Fonts <link> tags here in <head> -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kodchasan:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;1,200;1,300;1,400;1,500;1,600;1,700&family=Sarabun:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">

    <style>
        /* Fixed '-' to '*' */
        * {
            box-sizing: border-box;
        }

        body {
            /* 2. Apply the font here */
            font-family: "Sarabun", sans-serif;
            margin: 0;
            min-height: 100vh;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: grey;
            color: white;
        }

        h1, p, td {
            color: aqua;
        }
    </style>
</head>

<body>
    <style>
        form {
    background-color: rgba(30, 30, 30, 0.85); /* Dark semi-transparent card */
    padding: 30px;
    border-radius: 16px;                      /* Rounded corners */
    border: 1px solid rgba(0, 255, 255, 0.4); /* Subtle aqua border */
    box-shadow: 0 0 25px rgba(0, 255, 255, 0.25); /* Aqua halo glow around the form */
    backdrop-filter: blur(8px);               /* Frosted glass effect */
}
    </style>
    <h1 text-align="right">
        Workshop#HTML-FORM
    </h1>
    <form action="#" method="GET">
        <table>
            <thead>
                <tr>
                    <th>
                        ข้อมูลส่วนตัว
                    </th>
                    <th>
                        กรอกข้อมูลส่วนตัวของคุณ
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
                    <select id="favorite color" name="color" size="1">

                        <option value="blue">สีฟ้า</option>
                        <option value="red">สีแดง</option>
                        <option value="green">สีเขียว</option>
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


        </table>
    </form>
</body>

</html>
