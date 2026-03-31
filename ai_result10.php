<?php
// ---------------- POST DATA ----------------
$name = $_POST['name'] ?? "Student";
$city = $_POST['city'] ?? "Surat"; 
$stream = $_POST['stream'] ?? "Science";

// ---------------- STATE MAPPING ----------------
function getState($city){
    $city = ucfirst(strtolower($city));
    $map = [
        "Ahmedabad"=>"Gujarat", "Surat"=>"Gujarat", "Rajkot"=>"Gujarat", "Vadodara"=>"Gujarat",
        "Mumbai"=>"Maharashtra", "Pune"=>"Maharashtra", "Nagpur"=>"Maharashtra",
        "Jaipur"=>"Rajasthan", "Udaipur"=>"Rajasthan", "Kota"=>"Rajasthan",
        "Lucknow"=>"Uttar Pradesh", "Noida"=>"Uttar Pradesh", "Kanpur"=>"Uttar Pradesh",
        "Indore"=>"Madhya Pradesh", "Bhopal"=>"Madhya Pradesh",
        "Patna"=>"Bihar", "Kolkata"=>"West Bengal", "Chennai"=>"Tamil Nadu",
        "Bangalore"=>"Karnataka", "Hyderabad"=>"Telangana", "Chandigarh"=>"Punjab"
    ];
    return $map[$city] ?? "Gujarat"; // Default Gujarat
}

$state = getState($city);

// ---------------- ALL 28 STATES DATA ----------------
$schoolsData = [
    "Andhra Pradesh" => [
        "Science" => [["name" => "Chaitanya School, Vizag", "link" => "https://srichaitanya.net"], ["name" => "DPS, Visakhapatnam", "link" => "https://dpsvisakhapatnam.ac.in"]],
        "Commerce" => [["name" => "Loyola Public School", "link" => "https://loyolapublicschool.com"], ["name" => "Aditya Public School", "link" => "https://aditya.ac.in"]],
        "Arts" => [["name" => "Johnson Grammar School", "link" => "https://jgschool.org"], ["name" => "Little Angels", "link" => "https://littleangelsschool.org"]]
    ],
    "Arunachal Pradesh" => [
        "Science" => [["name" => "VKV, Itanagar", "link" => "https://vkv.aptani.org"], ["name" => "RKM School, Along", "link" => "https://rkmaloong.org"]],
        "Commerce" => [["name" => "Don Bosco, Itanagar", "link" => "https://dbcitnagar.ac.in"], ["name" => "Holy Cross, Itanagar", "link" => "https://holycrossitanagar.com"]],
        "Arts" => [["name" => "JNV, Doimukh", "link" => "https://navodaya.gov.in"], ["name" => "Tawang Public School", "link" => "https://tawangpublicschool.com"]]
    ],
    "Assam" => [
        "Science" => [["name" => "Salt Brook Academy", "link" => "https://saltbrookacademy.com"], ["name" => "DPS, Guwahati", "link" => "https://dpsguwahati.org"]],
        "Commerce" => [["name" => "Maria's Public School", "link" => "https://mariaspublicschool.org"], ["name" => "Sarla Birla Gyan Jyoti", "link" => "https://saralabirla.ac.in"]],
        "Arts" => [["name" => "Assam Valley School", "link" => "https://assamvalleyschool.com"], ["name" => "Don Bosco, Panbazar", "link" => "https://donboscopanbazar.org"]]
    ],
    "Bihar" => [
        "Science" => [["name" => "St. Michael's, Patna", "link" => "https://stmichaelspatna.edu.in"], ["name" => "DPS, Patna", "link" => "https://dpspatna.com"]],
        "Commerce" => [["name" => "Patna Central School", "link" => "https://patnacentralschool.com"], ["name" => "St. Joseph's Convent", "link" => "https://sjconventpatna.org"]],
        "Arts" => [["name" => "Mount Carmel Patna", "link" => "https://mountcarmelpatna.com"], ["name" => "Radiant International", "link" => "https://radiantpatna.com"]]
    ],
    "Chhattisgarh" => [
        "Science" => [["name" => "DPS, Raipur", "link" => "https://dpsraipur.com"], ["name" => "NH Goel World School", "link" => "https://nhgoel.com"]],
        "Commerce" => [["name" => "Sharda Vidyalaya", "link" => "https://shardavidyalaya.edu.in"], ["name" => "Brighton International", "link" => "https://brightoninternational.in"]],
        "Arts" => [["name" => "Kanger Valley Academy", "link" => "https://kvacademy.in"], ["name" => "St. Xavier's, Raipur", "link" => "https://stxaviersraipur.com"]]
    ],
    "Goa" => [
        "Science" => [["name" => "Sharada Mandir School", "link" => "https://sharadamandirschool.edu.in"], ["name" => "Don Bosco High School", "link" => "https://donbosco-panjim.org"]],
        "Commerce" => [["name" => "Loyola High School", "link" => "https://loyolagoa.edu.in"], ["name" => "Rosary School", "link" => "https://rosarycollege.org"]],
        "Arts" => [["name" => "Lady of the Rosary", "link" => "https://rosaryhighschool.com"], ["name" => "People's High School", "link" => "https://peopleshighschool.org"]]
    ],
    "Gujarat" => [
        "Science" => [["name" => "Swaminarayan Sanskar School", "link" => "https://sss-school.org"], ["name" => "DPS, Ahmedabad", "link" => "https://www.dpsahmedabad.org"]],
        "Commerce" => [["name" => "St. Kabir School", "link" => "https://stkabirschool.org"], ["name" => "Bhavan's Adarsh Vidyalaya", "link" => "https://bhavansgujarat.org"]],
        "Arts" => [["name" => "Navyug School, Surat", "link" => "https://navyugschool.com"], ["name" => "Rosary High School", "link" => "https://rosaryschool.org"]]
    ],
    "Haryana" => [
        "Science" => [["name" => "Heritage Xperiential", "link" => "https://heritagexperiential.org"], ["name" => "DPS, Sushant Lok", "link" => "https://dpssl.net"]],
        "Commerce" => [["name" => "GD Goenka, Gurgaon", "link" => "https://gdgoenka-gurgaon.com"], ["name" => "Shiv Nadar School", "link" => "https://shivnadarschool.edu.in"]],
        "Arts" => [["name" => "Shalom Hills", "link" => "https://shalomhills.com"], ["name" => "Scottish High", "link" => "https://scottishigh.com"]]
    ],
    "Himachal Pradesh" => [
        "Science" => [["name" => "Bishop Cotton, Shimla", "link" => "https://bishopcottonshimla.com"], ["name" => "Lawrence Sanawar", "link" => "https://sanawar.edu.in"]],
        "Commerce" => [["name" => "Chapslee School", "link" => "https://chapsleeschool.com"], ["name" => "Loreto Tara Hall", "link" => "https://loretotarahall.edu.in"]],
        "Arts" => [["name" => "Shimla Public School", "link" => "https://shimlapublicschool.com"], ["name" => "Himalayan International", "link" => "https://himalayaninternationalschool.com"]]
    ],
    "Jharkhand" => [
        "Science" => [["name" => "DPS, Ranchi", "link" => "https://dpsranchi.com"], ["name" => "Loyola, Jamshedpur", "link" => "https://loyolajsr.com"]],
        "Commerce" => [["name" => "Sacred Heart, JSR", "link" => "https://shcjsr.com"], ["name" => "Hill Top School", "link" => "https://hilltopschooljsr.com"]],
        "Arts" => [["name" => "Loreto Convent, Ranchi", "link" => "https://loretoranchi.com"], ["name" => "Carmel Dhanbad", "link" => "https://carmeldhanbad.edu.in"]]
    ],
    "Karnataka" => [
        "Science" => [["name" => "National Public School", "link" => "https://nps.ac.in"], ["name" => "Bishop Cotton Boys", "link" => "https://bishopcottonboysschool.edu.in"]],
        "Commerce" => [["name" => "Kumarans School", "link" => "https://kumarans.org"], ["name" => "Jain School", "link" => "https://jainpucollege.ac.in"]],
        "Arts" => [["name" => "Inventure Academy", "link" => "https://inventureacademy.com"], ["name" => "The Valley School", "link" => "https://thevalleyschool.info"]]
    ],
    "Kerala" => [
        "Science" => [["name" => "Loyola, Trivandrum", "link" => "https://loyolaschooltvm.org"], ["name" => "Pallikoodam School", "link" => "https://pallikoodam.org"]],
        "Commerce" => [["name" => "Rajagiri Public School", "link" => "https://rajagiripublicschool.edu.in"], ["name" => "Toc H Public School", "link" => "https://tochpublicschool.com"]],
        "Arts" => [["name" => "Trivandrum International", "link" => "https://trins.org"], ["name" => "Global Public School", "link" => "https://globalpublicschool.org"]]
    ],
    "Madhya Pradesh" => [
        "Science" => [["name" => "Emerald Heights, Indore", "link" => "https://emeraldheights.edu.in"], ["name" => "Scindia School", "link" => "https://scindia.edu"]],
        "Commerce" => [["name" => "Shishukunj International", "link" => "https://shishukunj.in"], ["name" => "Campian School", "link" => "https://campianschool.ac.in"]],
        "Arts" => [["name" => "Daly College, Indore", "link" => "https://dcindore.org"], ["name" => "Pragya Girls School", "link" => "https://pragyagirlsschool.com"]]
    ],
    "Maharashtra" => [
        "Science" => [["name" => "Laxmanrao Apte High School", "link" => "http://apteschool.com"], ["name" => "Bhavan's College Section", "link" => "https://bhavanscollege.org"]],
        "Commerce" => [["name" => "Symbiosis School", "link" => "https://symbiosiscollege.edu.in"], ["name" => "R.A. Podar School", "link" => "https://rapodar.ac.in"]],
        "Arts" => [["name" => "St. Xavier's High School", "link" => "https://xaviers.edu"], ["name" => "Sophia High School", "link" => "https://sophiacollegemumbai.com"]]
    ],
    "Manipur" => [
        "Science" => [["name" => "Herbert School", "link" => "https://herbertschool.edu.in"], ["name" => "St. Joseph's Imphal", "link" => "https://stjosephimphal.com"]],
        "Commerce" => [["name" => "Standard Robarth", "link" => "https://standardrobarth.com"], ["name" => "Maria Montessori", "link" => "https://mariamontessoriimphal.org"]],
        "Arts" => [["name" => "Nirmalabas High", "link" => "https://nirmalabasimphal.com"], ["name" => "Heritage Convent", "link" => "https://heritageconvent.com"]]
    ],
    "Meghalaya" => [
        "Science" => [["name" => "St. Edmund's, Shillong", "link" => "https://sec.edu.in"], ["name" => "APS Shillong", "link" => "https://apsshillong.in"]],
        "Commerce" => [["name" => "St. Mary's School", "link" => "https://stmarysshillong.edu.in"], ["name" => "Loreto Convent", "link" => "https://loretoshillong.org"]],
        "Arts" => [["name" => "All Saints' School", "link" => "https://allsaints.edu.in"], ["name" => "Seven Set School", "link" => "https://sevenset.edu.in"]]
    ],
    "Mizoram" => [
        "Science" => [["name" => "St. Paul's, Aizawl", "link" => "https://stpaulshss.edu.in"], ["name" => "Home Missions School", "link" => "https://homemissions.edu.in"]],
        "Commerce" => [["name" => "Synod High School", "link" => "https://synodhss.edu.in"], ["name" => "Mount Carmel School", "link" => "https://mcsaizawl.in"]],
        "Arts" => [["name" => "Zirtiri School", "link" => "https://zrhs.edu.in"], ["name" => "Mizoram Public School", "link" => "https://mpsaizawl.in"]]
    ],
    "Nagaland" => [
        "Science" => [["name" => "Don Bosco, Kohima", "link" => "https://dbskohima.org"], ["name" => "Little Flower High", "link" => "https://lfhskohima.com"]],
        "Commerce" => [["name" => "Pranab Vidyapith", "link" => "https://pvhssdimapur.com"], ["name" => "Christian High School", "link" => "https://chssdimapur.org"]],
        "Arts" => [["name" => "Mezhur High School", "link" => "https://mezhurhss.edu.in"], ["name" => "Fernwood School", "link" => "https://fernwoodkohima.com"]]
    ],
    "Odisha" => [
        "Science" => [["name" => "SAI International", "link" => "https://saiinternational.edu.in"], ["name" => "Mother's Public School", "link" => "https://mothers.edu.in"]],
        "Commerce" => [["name" => "BJEM School", "link" => "https://bjemschool.org"], ["name" => "St. Joseph's, BBSR", "link" => "https://stjosephbbsr.org"]],
        "Arts" => [["name" => "Bhubaneswar Model", "link" => "https://bmps.org.in"], ["name" => "KV, Cuttack", "link" => "https://kvcuttack.org"]]
    ],
    "Punjab" => [
        "Science" => [["name" => "Spring Dale School", "link" => "https://springdales.org"], ["name" => "DPS, Ludhiana", "link" => "https://dpsludhiana.com"]],
        "Commerce" => [["name" => "Sacred Heart Convent", "link" => "https://sacredheartludhiana.org"], ["name" => "Cambridge International", "link" => "https://cambridgejalandhar.com"]],
        "Arts" => [["name" => "Yadavindra Public School", "link" => "https://ypspatiala.in"], ["name" => "Mount Carmel School", "link" => "https://mountcarmelchd.org"]]
    ],
    "Rajasthan" => [
        "Science" => [["name" => "Bansal School, Kota", "link" => "https://bansalpublicschool.com"], ["name" => "Neerja Modi School", "link" => "https://nmsjaipur.org"]],
        "Commerce" => [["name" => "St. Xavier's School", "link" => "https://stxaviersjaipur.org"], ["name" => "Seedling Public School", "link" => "https://seedlingschools.com"]],
        "Arts" => [["name" => "Sophia School, Ajmer", "link" => "https://sophiaschoolajmer.in"], ["name" => "Mayo College Girls", "link" => "https://mcgs.ac.in"]]
    ],
    "Sikkim" => [
        "Science" => [["name" => "Tashi Namgyal Academy", "link" => "https://tnagangtok.com"], ["name" => "Paljor Namgyal Girls", "link" => "https://pngss.edu.in"]],
        "Commerce" => [["name" => "Sikkim Public School", "link" => "https://sikkimpublicschool.com"], ["name" => "Namchi Public School", "link" => "https://namchipublicschool.edu.in"]],
        "Arts" => [["name" => "West Point High", "link" => "https://wpsssgangtok.org"], ["name" => "Baha'i School", "link" => "https://bahaischool.org"]]
    ],
    "Tamil Nadu" => [
        "Science" => [["name" => "PSBB School", "link" => "https://psbbschools.ac.in"], ["name" => "DAV Boys, Chennai", "link" => "https://davboysmogappair.com"]],
        "Commerce" => [["name" => "Chettinad Vidyashram", "link" => "http://chettinadvidyashram.org"], ["name" => "Don Bosco, Egmore", "link" => "https://donboscoegmore.com"]],
        "Arts" => [["name" => "Good Shepherd School", "link" => "https://goodshepherdchennai.org"], ["name" => "Velammal International", "link" => "https://velammalmain.com"]]
    ],
    "Telangana" => [
        "Science" => [["name" => "HPS Begumpet", "link" => "https://hpsbegumpet.org.in"], ["name" => "Gitanjali School", "link" => "https://gitanjalischools.com"]],
        "Commerce" => [["name" => "Villa Marie School Section", "link" => "https://villamariecollege.com"], ["name" => "Oakridge School", "link" => "https://oakridge.in"]],
        "Arts" => [["name" => "Chirec International", "link" => "https://chirec.ac.in"], ["name" => "Indus International", "link" => "https://indusschool.com"]]
    ],
    "Tripura" => [
        "Science" => [["name" => "Shishu Bihar School", "link" => "https://shishubiharhss.com"], ["name" => "Holy Cross, Agartala", "link" => "https://holycrossschoolagartala.in"]],
        "Commerce" => [["name" => "Don Bosco, Agartala", "link" => "https://dbagartala.in"], ["name" => "St. Paul's, Agartala", "link" => "https://stpaulsagartala.org"]],
        "Arts" => [["name" => "Auxilium Girls' School", "link" => "https://auxiliumagartala.org"], ["name" => "Sri Krishna Mission", "link" => "https://skmsagartala.org"]]
    ],
    "Uttar Pradesh" => [
        "Science" => [["name" => "City Montessori School", "link" => "https://cmseducation.org"], ["name" => "Amity International", "link" => "https://amity.edu/ais"]],
        "Commerce" => [["name" => "Lotus Valley School", "link" => "https://lotusvalley.com"], ["name" => "Sunbeam School", "link" => "https://sunbeamschools.com"]],
        "Arts" => [["name" => "The Heritage School", "link" => "https://theheritageschool.in"], ["name" => "Loreto Convent", "link" => "https://loretolucknow.com"]]
    ],
    "Uttarakhand" => [
        "Science" => [["name" => "The Doon School", "link" => "https://doonschool.com"], ["name" => "Welham Boys", "link" => "https://welhamboys.org"]],
        "Commerce" => [["name" => "Woodstock School", "link" => "https://woodstockschool.in"], ["name" => "The Asian School", "link" => "https://theasianschool.net"]],
        "Arts" => [["name" => "Unison World School", "link" => "https://uws.edu.in"], ["name" => "Ecole Globale", "link" => "https://ecoleglobale.com"]]
    ],
    "West Bengal" => [
        "Science" => [["name" => "St. Xavier's School", "link" => "https://sxcs.edu.in"], ["name" => "South Point High", "link" => "https://southpoint.edu.in"]],
        "Commerce" => [["name" => "Don Bosco High School", "link" => "https://donboscoparkcircus.org"], ["name" => "Modern High for Girls", "link" => "https://mhsforgirls.edu.in"]],
        "Arts" => [["name" => "Patha Bhavan", "link" => "https://pathabhavan.com"], ["name" => "Garden High School", "link" => "https://gardenhighschool.in"]]
    ]
];
?>

<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <title>Path To Success - Results</title>
    <style>
        body { margin:0; font-family: 'Segoe UI', sans-serif; background: #f0f2f5; color: #333; }
        .header { background: #2d6cdf; color: white; padding: 40px 20px; text-align: center; }
        .container { max-width: 1100px; margin: -30px auto 40px; padding: 20px; }
        .section { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 30px; }
        h3 { color: #2d6cdf; border-bottom: 2px solid #f0f2f5; padding-bottom: 10px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 15px; }
        .card { border: 1px solid #e1e4e8; padding: 20px; border-radius: 10px; transition: 0.3s; background: #fff; }
        .card:hover { border-color: #2d6cdf; transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .card b { font-size: 1.1rem; color: #222; }
        .btn { display: inline-block; background: #2d6cdf; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; margin-top: 15px; font-weight: bold; }
        .btn:hover { background: #1a4da1; }
        .info-bar { background: #e8f0fe; color: #2d6cdf; padding: 10px; border-radius: 5px; margin-bottom: 20px; font-weight: bold; }
    </style>
</head>
<body>

<div class="header">
    <h1>Path To Success</h1>
</div>

<div class="container">
    <div class="section">
        <div class="info-bar">
            👋 Hello, <?php echo htmlspecialchars($name); ?> | Location: <?php echo htmlspecialchars($city); ?> (<?php echo $state; ?>) | Stream: <?php echo $stream; ?>
        </div>

        <h3>🏫 Recommended High Schools (11th & 12th)</h3>
        <div class="grid">
            <?php
            if(isset($schoolsData[$state][$stream])){
                foreach($schoolsData[$state][$stream] as $school){
                    echo "<div class='card'>
                            <b>".$school['name']."</b><br>
                            <small>Board: State / CBSE / ICSE</small><br>
                            <a href='".$school['link']."' class='btn' target='_blank'>Visit School Site</a>
                          </div>";
                }
            } else {
                echo "<div class='card'>આ રાજ્ય માટે અત્યારે ડેટા ઉપલબ્ધ નથી.</div>";
            }
            ?>
        </div>
    </div>

    <div class="section">
        <h3>💼 Career Options (Without Graduation)</h3>
        <div class="grid">
            <div class="card"><b>Chartered Accountancy (CA)</b><br><small>Start after 12th</small><br><a href="https://www.icai.org" class="btn" target="_blank">ICAI Site</a></div>
            <div class="card"><b>Company Secretary (CS)</b><br><small>Start after 12th</small><br><a href="https://www.icsi.edu" class="btn" target="_blank">ICSI Site</a></div>
            <div class="card"><b>Digital Marketing</b><br><small>Skill based career</small><br><a href="https://www.google.com/search?q=digital+marketing+courses" class="btn" target="_blank">Search Courses</a></div>
        </div>
    </div>

    <div class="section">
        <h3>🏛️ Government Competitive Exams</h3>
        <div class="grid">
            <div class="card"><b>SSC (Staff Selection)</b><br><a href="https://ssc.nic.in" class="btn" target="_blank">SSC Website</a></div>
            <div class="card"><b>NDA (Defense)</b><br><a href="https://upsc.gov.in" class="btn" target="_blank">UPSC Website</a></div>
            <div class="card"><b>Railway (RRB)</b><br><a href="https://www.rrbcdg.gov.in" class="btn" target="_blank">RRB Website</a></div>
        </div>
    </div>
</div>

</body>
</html>