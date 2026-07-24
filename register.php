<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IPT10 - Lab Activity 1</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 24px;
            background: #f5f7fb;
            color: #1f2937;
        }

        .card {
            max-width: 720px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .logo-wrap {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .logo-wrap img {
            max-width: 220px;
            width: 100%;
            height: auto;
            display: block;
        }

        form {
            margin-top: 8px;
        }

        form > div {
            margin-bottom: 14px;
        }

        label {
            display: inline-block;
            margin-bottom: 6px;
            font-weight: 700;
        }

        input[type="text"],
        input[type="date"],
        input[type="email"],
        select {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #fff;
            color: #1f2937;
        }

        .inline-options {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }

        .inline-options label {
            margin: 0;
            font-weight: 400;
        }

        .actions {
            margin-top: 20px;
        }

        button {
            margin-right: 8px;
            padding: 10px 16px;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
        }

        button[type="reset"] {
            background: #e5e7eb;
            color: #111827;
        }

        button[type="submit"] {
            background: #2563eb;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo-wrap">
            <img src="https://paascu.org.ph/wp-content/uploads/2025/05/image_2025-05-14_092530650.png" alt="PAAASCU Logo">
        </div>

        <form action="summary.php" method="post">
            <div>
                <label for="name">Name:</label>
                <input type="text" name="name" id="name" required>
            </div>
            <div>
                <label for="dob">Date of birth:</label>
                <input type="date" name="dob" id="dob">
            </div>
            <div>
                <label for="sex">Sex:</label>
                <div class="inline-options">
                    <span>
                        <input type="radio" name="sex" value="male" id="male">
                        <label for="male">Male</label>
                    </span>
                    <span>
                        <input type="radio" name="sex" value="female" id="female">
                        <label for="female">Female</label>
                    </span>
                </div>
            </div>
            <div>
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" required>
            </div>
            <div>
                <label for="address">Address:</label>
                <input type="text" name="address" id="address">
            </div>
            <div>
                <label for="department">College Department:</label>
                <select name="department" id="department">
                    <option></option>
                    <option value="CCS">CCS</option>
                    <option value="CAMP">CAMP</option>
                    <option value="CBA">CBA</option>
                </select>
            </div>
            <div>
                <label for="program">Program:</label>
                <select name="program" id="program">
                    <option></option>
                    <option value="BSIT">BSIT</option>
                    <option value="BSCS">BSCS</option>
                    <option value="BSIS">BMMA</option>
                </select>
            </div>
            <div class="actions">
                <button type="reset">Reset</button>
                <button type="submit">Submit</button>
            </div>
        </form>
    </div>
</body>
</html>