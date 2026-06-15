<?php
$file = 'votes.txt';
if (!file_exists($file)) {
    file_put_contents($file, "Apple:0\nSamsung:0\nXiaomi:0\nMoto:0\nBBK:0");
}
if (isset($_POST['vote'])) {
    $current = file_get_contents($file);
    preg_match('/Apple:(\d+)/', $current, $apple_m);
    preg_match('/Samsung:(\d+)/', $current, $samsung_m);
    preg_match('/Xiaomi:(\d+)/', $current, $xiaomi_m);
    preg_match('/Moto:(\d+)/', $current, $moto_m);
    preg_match('/BBK:(\d+)/', $current, $bbk_m);
    $votes = [
        'Apple' => $apple_m[1] ?? 0,
        'Samsung' => $samsung_m[1] ?? 0,
        'Xiaomi' => $xiaomi_m[1] ?? 0,
        'Moto' => $moto_m[1] ?? 0,
        'BBK' => $bbk_m[1] ?? 0
    ];
    $choice = $_POST['vote'];
    if (array_key_exists($choice, $votes)) {
        $votes[$choice]++;
    }
    $new_content = "Apple:{$votes['Apple']}\nSamsung:{$votes['Samsung']}\nXiaomi:{$votes['Xiaomi']}\nMoto:{$votes['Moto']}\nBBK:{$votes['BBK']}";
    file_put_contents($file, $new_content);
    header("Location: index.php");
    exit;
}
$current = file_get_contents($file);
preg_match('/Apple:(\d+)/', $current, $apple_m);
preg_match('/Samsung:(\d+)/', $current, $samsung_m);
preg_match('/Xiaomi:(\d+)/', $current, $xiaomi_m);
preg_match('/Moto:(\d+)/', $current, $moto_m);
preg_match('/BBK:(\d+)/', $current, $bbk_m);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smartphone Brand War</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            max-width: 480px;
            width: 100%;
            background: rgba(255,255,255,0.98);
            padding: 40px 36px;
            border-radius: 24px;
            box-shadow: 0 24px 60px rgba(0,0,0,0.2);
        }

        .trophy {
            font-size: 48px;
            margin-bottom: 10px;
        }

        h1 {
            color: #1a1a2e;
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 6px;
            letter-spacing: -0.3px;
        }

        .subtitle {
            color: #888;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .vote-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            font-weight: 700;
            padding: 16px 20px;
            margin: 10px 0;
            cursor: pointer;
            border: none;
            border-radius: 14px;
            color: white;
            letter-spacing: 0.2px;
            transition: transform 0.15s ease, box-shadow 0.15s ease, opacity 0.15s;
            position: relative;
            overflow: hidden;
        }

        .vote-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0.12);
            opacity: 0;
            transition: opacity 0.2s;
        }

        .vote-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .vote-btn:hover::before { opacity: 1; }
        .vote-btn:active { transform: translateY(0px); opacity: 0.9; }

        .brand-name { display: flex; align-items: center; gap: 10px; }
        .brand-emoji { font-size: 20px; }

        .vote-count {
            background: rgba(255,255,255,0.22);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        /* Brand Colors */
        .apple   { background: linear-gradient(135deg, #1c1c1e, #3a3a3c); box-shadow: 0 4px 15px rgba(0,0,0,0.3); }
        .samsung { background: linear-gradient(135deg, #1428A0, #1e3fc4); box-shadow: 0 4px 15px rgba(20,40,160,0.35); }
        .xiaomi  { background: linear-gradient(135deg, #FF6900, #ff8c00); box-shadow: 0 4px 15px rgba(255,105,0,0.35); }
        .moto    { background: linear-gradient(135deg, #2c2c2c, #444); box-shadow: 0 4px 15px rgba(0,0,0,0.25); }
        .bbk     { background: linear-gradient(135deg, #0055FF, #0077ff); box-shadow: 0 4px 15px rgba(0,85,255,0.35); }

        .divider {
            border: none;
            border-top: 1px solid #f0f0f0;
            margin: 24px 0 18px;
        }

        .server-info {
            font-size: 12px;
            color: #999;
            background: #f8f9fa;
            padding: 12px 16px;
            border-radius: 10px;
            text-align: center;
            border: 1px solid #eee;
        }

        .server-info b {
            color: #555;
            font-weight: 700;
            display: block;
            margin-top: 3px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="trophy">🏆</div>
        <h1>Smartphone Brand War</h1>
        <p class="subtitle">Cast your vote for the best phone brand!</p>

        <form method="post">
            <button type="submit" name="vote" value="Apple" class="vote-btn apple">
                <span class="brand-name"><span class="brand-emoji">🍎</span> Apple</span>
                <span class="vote-count"><?php echo $apple_m[1] ?? 0; ?> votes</span>
            </button>
            <button type="submit" name="vote" value="Samsung" class="vote-btn samsung">
                <span class="brand-name"><span class="brand-emoji">📱</span> Samsung</span>
                <span class="vote-count"><?php echo $samsung_m[1] ?? 0; ?> votes</span>
            </button>
            <button type="submit" name="vote" value="Xiaomi" class="vote-btn xiaomi">
                <span class="brand-name"><span class="brand-emoji">🔥</span> Xiaomi</span>
                <span class="vote-count"><?php echo $xiaomi_m[1] ?? 0; ?> votes</span>
            </button>
            <button type="submit" name="vote" value="Moto" class="vote-btn moto">
                <span class="brand-name"><span class="brand-emoji">〽️</span> Motorola</span>
                <span class="vote-count"><?php echo $moto_m[1] ?? 0; ?> votes</span>
            </button>
            <button type="submit" name="vote" value="BBK" class="vote-btn bbk">
                <span class="brand-name"><span class="brand-emoji">⚡</span> BBK Electronics</span>
                <span class="vote-count"><?php echo $bbk_m[1] ?? 0; ?> votes</span>
            </button>
        </form>

        <hr class="divider">

        <div class="server-info">
            🖥️ Server handling request:
            <b><?php echo gethostname(); ?></b>
        </div>
    </div>
</body>
</html>