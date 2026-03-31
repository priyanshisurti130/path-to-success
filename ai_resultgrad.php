<?php
// 1. DATA RECEPTION & CLEANING
// We use trim() and strtolower() to make sure "Business " or "business" both work.
$name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : "Graduate Student";
$degree = isset($_POST['degree']) ? htmlspecialchars(trim($_POST['degree'])) : "Not Specified";

// This is the important part:
$user_choice = isset($_POST['career_preference']) ? strtolower(trim($_POST['career_preference'])) : "";

// 2. CONTENT DATABASE (English)
$content = [
    "job" => [
        "title" => "Corporate Career Roadmap",
        "items" => [
            ["name" => "LinkedIn Jobs", "desc" => "Best for networking and corporate roles.", "url" => "https://www.linkedin.com/jobs/"],
            ["name" => "Naukri.com", "desc" => "India's largest job portal for fresh graduates.", "url" => "https://www.naukri.com/"],
            ["name" => "Indeed India", "desc" => "Global search engine for local job listings.", "url" => "https://in.indeed.com/"]
        ]
    ],
    "higher study" => [
        "title" => "Academic Advancement Roadmap",
        "items" => [
            ["name" => "CAT Exam (MBA)", "desc" => "Entrance for top-tier Management Institutes.", "url" => "https://iimcat.ac.in/"],
            ["name" => "GATE Portal", "desc" => "For M.Tech and Engineering research careers.", "url" => "https://gate.iitk.ac.in/"],
            ["name" => "Study Abroad (IDP)", "desc" => "Guidance for Universities in UK, USA, & Canada.", "url" => "https://www.idp.com/india/"]
        ]
    ],
    "business" => [
        "title" => "Entrepreneurship Roadmap",
        "items" => [
            ["name" => "Startup India", "desc" => "Government funding and mentorship programs.", "url" => "https://www.startupindia.gov.in/"],
            ["name" => "MSME Registration", "desc" => "Official registration for business tax benefits.", "url" => "https://udyamregistration.gov.in/"],
            ["name" => "Shopify Commerce", "desc" => "Platform to launch your own online brand.", "url" => "https://www.shopify.com/in"]
        ]
    ]
];

// 3. SELECTION LOGIC
// If the user's choice matches our list, use it. If not, default to Job.
if (array_key_exists($user_choice, $content)) {
    $selected_path = $content[$user_choice];
    $display_label = ucwords($user_choice);
} else {
    $selected_path = $content["job"]; // Fallback
    $display_label = "Career (Default)";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Path To Success | Result Page</title>
    <style>
        :root { --primary: #2563eb; --bg: #f8fafc; --text: #1e293b; }
        body { margin:0; font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); }
        .header { background: var(--primary); color: white; padding: 60px 20px; text-align: center; }
        .container { max-width: 900px; margin: -40px auto 60px; padding: 0 20px; }
        .profile { background: white; padding: 30px; border-radius: 16px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .badge { background: #dbeafe; color: #1e40af; padding: 6px 16px; border-radius: 50px; font-size: 14px; font-weight: 700; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
        .card { background: white; padding: 25px; border-radius: 12px; border: 1px solid #e2e8f0; transition: 0.3s; }
        .card:hover { transform: translateY(-5px); border-color: var(--primary); }
        .card h3 { color: var(--primary); margin: 0 0 10px 0; }
        .btn { display: block; background: var(--primary); color: white; text-decoration: none; padding: 12px; border-radius: 8px; text-align: center; font-weight: 600; margin-top: 15px; }
        .debug-box { background: #fee2e2; border: 1px solid #ef4444; padding: 10px; font-family: monospace; font-size: 12px; margin-top: 20px; }
    </style>
</head>
<body>

<div class="header">
    <h1>Path To Success</h1>
    <p>Empowering Your Professional Journey</p>
</div>

<div class="container">
    <div class="profile">
        <h2>Hello, <?php echo htmlspecialchars($name); ?>!</h2>
        <p>Based on your interest in <strong><?php echo $display_label; ?></strong>, here are your next steps:</p>
        <div style="margin-top: 15px;">
            <span class="badge">Degree: <?php echo htmlspecialchars($degree); ?></span>
            <span class="badge">Goal: <?php echo $display_label; ?></span>
        </div>
    </div>

    <h2 style="margin-bottom: 20px;"><?php echo $selected_path['title']; ?></h2>
    
    <div class="grid">
        <?php foreach($selected_path['items'] as $item): ?>
        <div class="card">
            <h3><?php echo $item['name']; ?></h3>
            <p><?php echo $item['desc']; ?></p>
            <a href="<?php echo $item['url']; ?>" target="_blank" class="btn">Visit Website</a>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="debug-box">
        <strong>Debug Info for Developer:</strong><br>
        Form submitted value: "<?php echo $_POST['career_preference'] ?? 'NULL'; ?>"<br>
        Processed value: "<?php echo $user_choice; ?>"
    </div>
</div>

</body>
</html>