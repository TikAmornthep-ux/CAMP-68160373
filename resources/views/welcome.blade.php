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
        h1 ,p, td{
            color: aqua
        }
        body {
            width: 100%;
            align-content: center;
            background-color: grey;
            color: white;
        }
    </style>
    <p>
        123
    </p>
    <h1 text-align="right">
        Workshop#HTML-FORM
    </h1>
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


        </table>
    </form>
</body>

</html>
