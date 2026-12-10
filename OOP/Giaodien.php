<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin cá nhân</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 32px 16px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #eaf5ff 0%, #f5f2ff 55%, #e8fbf6 100%);
            color: #172554;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .form-card {
            width: min(100%, 440px);
            padding: 38px;
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 24px 60px rgba(49, 64, 112, 0.14);
        }

        .eyebrow {
            margin: 0 0 8px;
            color: #0f9f8f;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            color: #172554;
            font-size: clamp(1.7rem, 5vw, 2rem);
            letter-spacing: -0.04em;
        }

        .intro {
            margin: 10px 0 28px;
            color: #64748b;
            line-height: 1.6;
        }

        .field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-size: 0.92rem;
            font-weight: 600;
        }

        input {
            width: 100%;
            height: 50px;
            padding: 0 15px;
            border: 1px solid #dbe3ef;
            border-radius: 12px;
            outline: none;
            background: #fbfdff;
            color: #172554;
            font: inherit;
            transition: border-color 160ms ease, box-shadow 160ms ease;
        }

        input::placeholder {
            color: #9aa8bb;
        }

        input:focus {
            border-color: #5b7cfa;
            box-shadow: 0 0 0 4px rgba(91, 124, 250, 0.14);
        }

        .info {
            display: flex;
            gap: 10px;
            margin: 4px 0 22px;
            padding: 13px 14px;
            border: 1px solid #d9f3ed;
            border-radius: 12px;
            background: #f0fbf8;
            color: #47766f;
            font-size: 0.88rem;
            line-height: 1.5;
        }

        .info-icon {
            flex: 0 0 auto;
            color: #0f9f8f;
            font-weight: 800;
        }

        .submit-button {
            width: 100%;
            min-height: 50px;
            border: 0;
            border-radius: 12px;
            background: linear-gradient(100deg, #536df3, #7657dc);
            box-shadow: 0 9px 18px rgba(91, 99, 220, 0.24);
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
            transition: transform 160ms ease, box-shadow 160ms ease;
        }

        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 22px rgba(91, 99, 220, 0.3);
        }

        .submit-button:focus-visible {
            outline: 3px solid #a5b4fc;
            outline-offset: 3px;
        }

        @media (max-width: 480px) {
            .form-card {
                padding: 28px 22px;
            }
        }
    </style>
</head>
<body>
    <main class="form-card">
        <h1>Thông tin của bạn</h1>      

        <form method="post" action="result.php">
            <div class="field">
                <label for="name">Name</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    autocomplete="name"
                    required
                >
            </div>

            <div class="field">
                <label for="age">Age</label>
                <input
                    id="age"
                    name="age"
                    type="number"
                    min="0"
                    step="1"
                    required
                >
            </div>

            <button class="submit-button" type="submit">Gửi thông tin</button>
        </form>
    </main>
</body>
</html>