<?php
$name = $_GET['name'] ?? "Student";
$city = $_GET['city'] ?? "Surat";
$stateInput = $_GET['state'] ?? "Gujarat";
$stream = $_GET['stream'] ?? "Science";

// ૨૮ રાજ્યોનો ડેટાબેઝ
$collegesData = [
    "Andhra Pradesh" => [
        "Science" => [["name" => "Andhra University", "link" => "https://www.andhrauniversity.edu.in"], ["name" => "Sri Venkateswara University", "link" => "https://svuniversity.edu.in"]],
        "Commerce" => [["name" => "Badruka College", "link" => "https://badruka.com"], ["name" => "Aditya Degree College", "link" => "https://aditya.ac.in"]],
        "Arts" => [["name" => "AVN College", "link" => "http://avncollege.ac.in"], ["name" => "Noble College", "link" => "https://noblecollege.in"]]
    ],
    "Arunachal Pradesh" => [
        "Science" => [["name" => "Rajiv Gandhi University", "link" => "https://rgu.ac.in"], ["name" => "Dera Natung Govt College", "link" => "https://dngc.ac.in"]],
        "Commerce" => [["name" => "Don Bosco College", "link" => "https://dbcitnagar.ac.in"], ["name" => "Saint Claret College", "link" => "https://sccz.edu.in"]],
        "Arts" => [["name" => "Saint Claret College", "link" => "https://sccz.edu.in"], ["name" => "Don Bosco College", "link" => "https://dbcitnagar.ac.in"]]
    ],
    "Assam" => [
        "Science" => [["name" => "Cotton University", "link" => "https://cottonuniversity.ac.in"], ["name" => "B. Borooah College", "link" => "https://bborooahcollege.ac.in"]],
        "Commerce" => [["name" => "Gauhati Commerce College", "link" => "http://www.gccgauhati.ac.in"], ["name" => "KC Das Commerce College", "link" => "https://kcdccollege.ac.in"]],
        "Arts" => [["name" => "Cotton University (Arts)", "link" => "https://cottonuniversity.ac.in"], ["name" => "Handique Girls' College", "link" => "https://hgcollege.edu.in"]]
    ],
    "Bihar" => [
        "Science" => [["name" => "Patna Science College", "link" => "http://www.patnasciencecollege.ac.in"], ["name" => "A.N. College", "link" => "https://ancpatna.ac.in"]],
        "Commerce" => [["name" => "Vanijya Mahavidyalaya", "link" => "http://www.vmpu.in"], ["name" => "Magadh Mahila College", "link" => "https://magadhmahilacollege.org"]],
        "Arts" => [["name" => "Patna College", "link" => "http://www.patnacollege.ac.in"], ["name" => "College of Commerce", "link" => "https://cocaspatna.ac.in"]]
    ],
    "Chhattisgarh" => [
        "Science" => [["name" => "Govt V.Y.T. PG College", "link" => "http://govtsciencecollegedurg.ac.in"], ["name" => "St. Thomas College", "link" => "https://stthomascollegebhilai.in"]],
        "Commerce" => [["name" => "Durga College", "link" => "http://durgacollege.in"], ["name" => "Pragati College", "link" => "http://pragaticollege.com"]],
        "Arts" => [["name" => "Govt DB Girls PG College", "link" => "http://www.dbgirls.org"], ["name" => "GGU Bilaspur", "link" => "https://www.ggu.ac.in"]]
    ],
    "Goa" => [
        "Science" => [["name" => "Dhempe College", "link" => "https://www.dhempecollege.edu.in"], ["name" => "Chowgule College", "link" => "https://www.chowgules.ac.in"]],
        "Commerce" => [["name" => "MES College", "link" => "https://mescollege.org"], ["name" => "Dempo College", "link" => "https://dempocollege.edu.in"]],
        "Arts" => [["name" => "Chowgule College (Arts)", "link" => "https://www.chowgules.ac.in"], ["name" => "Carmel College", "link" => "https://carmelcollegegoa.org"]]
    ],
    "Gujarat" => [
        "Science" => [["name" => "St. Xavier's, Ahmedabad", "link" => "https://sxca.edu.in"], ["name" => "MSU, Baroda", "link" => "https://msubaroda.ac.in"], ["name" => "MG Science", "link" => "https://mgscience.ac.in"], ["name" => "PT Science, Surat", "link" => "http://ptscience.ac.in"]],
        "Commerce" => [["name" => "HL College", "link" => "https://hlcollege.edu"], ["name" => "SDJIC, Surat", "link" => "https://sdjic.org"], ["name" => "H.A. College", "link" => "https://hacollege.edu.in"], ["name" => "NMIMS, Ahmedabad", "link" => "https://nmims.edu"]],
        "Arts" => [["name" => "LD Arts College", "link" => "https://ldarts.org"], ["name" => "MTB Arts, Surat", "link" => "https://mtbartscollege.org"], ["name" => "St. Xavier's (Arts)", "link" => "https://sxca.edu.in"], ["name" => "MSU Arts", "link" => "https://msubaroda.ac.in"]]
    ],
    "Haryana" => [
        "Science" => [["name" => "Kurukshetra University", "link" => "https://www.kuk.ac.in"], ["name" => "Dyal Singh College", "link" => "https://dsckarnal.ac.in"]],
        "Commerce" => [["name" => "DAV College, Faridabad", "link" => "https://davccfbd.ac.in"], ["name" => "GC Panchkula", "link" => "https://gcpanchkula.ac.in"]],
        "Arts" => [["name" => "Pt. JLN College", "link" => "https://gcfrbd.ac.in"], ["name" => "KMV Kharkhoda", "link" => "https://kmvkharkhoda.ac.in"]]
    ],
    "Himachal Pradesh" => [
        "Science" => [["name" => "HPU Shimla", "link" => "https://hpuniv.ac.in"], ["name" => "St. Bede's College", "link" => "https://www.stbedescollege.in"]],
        "Commerce" => [["name" => "St. Bede's (Commerce)", "link" => "https://www.stbedescollege.in"], ["name" => "MLSM College", "link" => "https://mlsm.in"]],
        "Arts" => [["name" => "GC Sanjauli (Arts)", "link" => "https://gcsanjauli.edu.in"], ["name" => "MLSM College (Arts)", "link" => "https://mlsm.in"]]
    ],
    "Jharkhand" => [
        "Science" => [["name" => "St. Xavier's, Ranchi", "link" => "https://www.sxcran.org"], ["name" => "Ranchi University", "link" => "https://www.ranchiuniversity.ac.in"]],
        "Commerce" => [["name" => "Marwari College, Ranchi", "link" => "https://www.marwaricollegeranchi.ac.in"], ["name" => "St. Xavier's Commerce", "link" => "https://www.sxcran.org"]],
        "Arts" => [["name" => "Ranchi Women's College", "link" => "https://www.ranchiwomenscollege.org"], ["name" => "Nirmala College", "link" => "http://nirmalacollegenet.org"]]
    ],
    "Karnataka" => [
        "Science" => [["name" => "IISc Bangalore", "link" => "https://iisc.ac.in"], ["name" => "Mount Carmel College", "link" => "https://mccblr.edu.in"]],
        "Commerce" => [["name" => "St. Joseph's Commerce", "link" => "https://www.sjcc.edu.in"], ["name" => "Christ University", "link" => "https://christuniversity.in"]],
        "Arts" => [["name" => "Christ (Arts)", "link" => "https://christuniversity.in"], ["name" => "Jyoti Nivas College", "link" => "https://jyotinivas.org"]]
    ],
    "Kerala" => [
        "Science" => [["name" => "University College TVM", "link" => "http://www.universitycollege.ac.in"], ["name" => "Sacred Heart College", "link" => "https://shcollege.ac.in"]],
        "Commerce" => [["name" => "St. Albert's College", "link" => "https://alberts.edu.in"], ["name" => "GC Chittur", "link" => "https://gctur.ac.in"]],
        "Arts" => [["name" => "Maharajas College", "link" => "https://maharajas.ac.in"], ["name" => "CMS College", "link" => "https://cmscollege.ac.in"]]
    ],
    "Madhya Pradesh" => [
        "Science" => [["name" => "Holkar Science College", "link" => "http://www.collegeholkar.org"], ["name" => "IEHE, Bhopal", "link" => "https://iehe.ac.in"]],
        "Commerce" => [["name" => "SVIM Indore", "link" => "https://svimi.org"], ["name" => "Renaissance College", "link" => "https://renaissance.ac.in"]],
        "Arts" => [["name" => "MLB College", "link" => "http://www.mlbgpgcollege.nic.in"], ["name" => "SNG Girls PG College", "link" => "https://snggpgcollege.edu.in"]]
    ],
    "Maharashtra" => [
        "Science" => [["name" => "Fergusson College", "link" => "https://fergusson.edu"], ["name" => "St. Xavier's, Mumbai", "link" => "https://xaviers.edu"]],
        "Commerce" => [["name" => "Sydenham College", "link" => "http://sydenham.ac.in"], ["name" => "R.A. Podar College", "link" => "https://rapodar.ac.in"]],
        "Arts" => [["name" => "Elphinstone College", "link" => "http://www.elphinstone.ac.in"], ["name" => "Sophia College", "link" => "https://sophiacollegemumbai.com"]]
    ],
    "Manipur" => [
        "Science" => [["name" => "Manipur University", "link" => "https://www.manipuruniv.ac.in"], ["name" => "D.M. College", "link" => "https://dmcscience.ac.in"]],
        "Commerce" => [["name" => "D.M. Commerce", "link" => "http://dmccommerce.ac.in"], ["name" => "Don Bosco Maram", "link" => "https://dbcmaram.ac.in"]],
        "Arts" => [["name" => "Manipur College", "link" => "https://manipurcollege.edu.in"], ["name" => "G.P. Women's College", "link" => "https://gpwomenscollege.ac.in"]]
    ],
    "Meghalaya" => [
        "Science" => [["name" => "St. Anthony's", "link" => "https://anthonys.ac.in"], ["name" => "St. Edmund's", "link" => "https://sec.edu.in"]],
        "Commerce" => [["name" => "Shillong Commerce", "link" => "https://shillongcommercecollege.ac.in"], ["name" => "Don Bosco Tura", "link" => "https://donboscocollege.ac.in"]],
        "Arts" => [["name" => "St. Mary's", "link" => "https://stmarysshillong.edu.in"], ["name" => "Tura Govt College", "link" => "https://turagovtcollege.ac.in"]]
    ],
    "Mizoram" => [
        "Science" => [["name" => "Mizoram University", "link" => "https://mzu.edu.in"], ["name" => "Pachhunga College", "link" => "https://pucollege.edu.in"]],
        "Commerce" => [["name" => "Hrangbana College", "link" => "https://ghbc.edu.in"], ["name" => "ICFAI Mizoram", "link" => "https://www.iumizoram.edu.in"]],
        "Arts" => [["name" => "Aizawl College", "link" => "https://gac.edu.in"], ["name" => "T. Romana College", "link" => "https://trcollege.edu.in"]]
    ],
    "Nagaland" => [
        "Science" => [["name" => "Kohima Science College", "link" => "https://kscj.ac.in"], ["name" => "Patkai College", "link" => "https://patkaicollege.edu.in"]],
        "Commerce" => [["name" => "PCC Dimapur", "link" => "http://pccdimapur.com"], ["name" => "Tetso College", "link" => "https://tetsocollege.org"]],
        "Arts" => [["name" => "Immanuel College", "link" => "https://immanuelcollege.in"], ["name" => "Dimapur Govt College", "link" => "https://dimapurgovtcollege.in"]]
    ],
    "Odisha" => [
        "Science" => [["name" => "BJB Autonomous College", "link" => "https://bjbcollege.in"], ["name" => "Ravenshaw University", "link" => "https://www.ravenshawuniversity.ac.in"]],
        "Commerce" => [["name" => "GM University", "link" => "https://www.gmuniversity.ac.in"], ["name" => "MPC College", "link" => "https://mpcautocollege.org.in"]],
        "Arts" => [["name" => "Rama Devi University", "link" => "https://rdwuniversity.nic.in"], ["name" => "Utkal University", "link" => "https://utkaluniversity.ac.in"]]
    ],
    "Punjab" => [
        "Science" => [["name" => "Panjab University", "link" => "https://puchd.ac.in"], ["name" => "GNDU", "link" => "https://online.gndu.ac.in"]],
        "Commerce" => [["name" => "GGSD College", "link" => "https://ggdsd.ac.in"], ["name" => "MCM DAV College", "link" => "https://mcmdavcwchd.edu.in"]],
        "Arts" => [["name" => "LPU (Arts)", "link" => "https://www.lpu.in"], ["name" => "Apeejay Fine Arts", "link" => "https://acfa.apeejay.edu"]]
    ],
    "Rajasthan" => [
        "Science" => [["name" => "Uniraj", "link" => "https://uniraj.ac.in"], ["name" => "St. Wilfred's", "link" => "https://stwilfreds.com"]],
        "Commerce" => [["name" => "Commerce College", "link" => "https://universitycommercecollege.ac.in"], ["name" => "Kanoria College", "link" => "https://kanoriacollege.in"]],
        "Arts" => [["name" => "Rajasthan College", "link" => "https://universityrajasthancollege.ac.in"], ["name" => "Sophia Girls College", "link" => "https://sophiacollegeajmer.in"]]
    ],
    "Sikkim" => [
        "Science" => [["name" => "Sikkim University", "link" => "https://cus.ac.in"], ["name" => "SMIT", "link" => "https://smit.smu.edu.in"]],
        "Commerce" => [["name" => "SGC Namchi", "link" => "https://sgcnamchi.com"], ["name" => "ICFAI Sikkim", "link" => "https://www.iusikkim.edu.in"]],
        "Arts" => [["name" => "Loyola Sikkim", "link" => "https://loyolacollegesikkim.org"], ["name" => "SRM Sikkim", "link" => "https://www.srmusikkim.edu.in"]]
    ],
    "Tamil Nadu" => [
        "Science" => [["name" => "Loyola College", "link" => "https://www.loyolacollege.edu"], ["name" => "MCC", "link" => "https://mcc.edu.in"]],
        "Commerce" => [["name" => "Ethiraj College", "link" => "https://ethirajcollege.edu.in"], ["name" => "Stella Maris", "link" => "https://stellamariscollege.edu.in"]],
        "Arts" => [["name" => "Madras University", "link" => "https://www.unom.ac.in"], ["name" => "American College", "link" => "https://americancollege.edu.in"]]
    ],
    "Telangana" => [
        "Science" => [["name" => "Osmania University", "link" => "https://www.osmania.ac.in"], ["name" => "Nizam College", "link" => "http://nizamcollege.ac.in"]],
        "Commerce" => [["name" => "IIMC", "link" => "http://iimc.edu.in"], ["name" => "Badruka College", "link" => "https://badruka.com"]],
        "Arts" => [["name" => "PSTU", "link" => "http://teluguuniversity.ac.in"], ["name" => "Villa Marie", "link" => "https://villamariecollege.com"]]
    ],
    "Tripura" => [
        "Science" => [["name" => "MBB College", "link" => "https://mbbcollege.in"], ["name" => "Tripura University", "link" => "https://www.tripurauniv.ac.in"]],
        "Commerce" => [["name" => "ICFAI Tripura", "link" => "https://www.iutripura.edu.in"], ["name" => "Holy Cross Agartala", "link" => "https://www.holycrosscollege.in"]],
        "Arts" => [["name" => "Women's College", "link" => "https://womenscollege.nic.in"], ["name" => "TIT Agartala", "link" => "https://titagartala.nic.in"]]
    ],
    "Uttar Pradesh" => [
        "Science" => [["name" => "BHU", "link" => "https://www.bhu.ac.in"], ["name" => "AMU", "link" => "https://amu.ac.in"]],
        "Commerce" => [["name" => "SRMU", "link" => "https://srmu.ac.in"], ["name" => "Galgotias University", "link" => "https://www.galgotiasuniversity.edu.in"]],
        "Arts" => [["name" => "IT College", "link" => "https://itcollege.ac.in"], ["name" => "St. John's Agra", "link" => "https://stjohnscollegeagra.org"]]
    ],
    "Uttarakhand" => [
        "Science" => [["name" => "HNB Garhwal", "link" => "https://www.hnbgu.ac.in"], ["name" => "Graphic Era", "link" => "https://geu.ac.in"]],
        "Commerce" => [["name" => "Doon University", "link" => "https://doonuniversity.ac.in"], ["name" => "IMS Unison", "link" => "https://www.iuu.ac"]],
        "Arts" => [["name" => "MKP College", "link" => "https://mkpcollege.in"], ["name" => "MB Govt College", "link" => "http://www.mbpgcollege.org"]]
    ],
    "West Bengal" => [
        "Science" => [["name" => "Presidency University", "link" => "https://www.presiuniv.ac.in"], ["name" => "St. Xavier's Kolkata", "link" => "https://www.sxccal.edu"]],
        "Commerce" => [["name" => "Goenka College", "link" => "http://goenkacollege.net"], ["name" => "Shri Shikshayatan", "link" => "https://shrishikshayatancollege.org"]],
        "Arts" => [["name" => "Loreto College", "link" => "https://loretocollege.in"], ["name" => "RK Mission Vidyamandira", "link" => "https://vidyamandira.ac.in"]]
    ]
];

$displayState = isset($collegesData[$stateInput]) ? $stateInput : "Gujarat";
$institutes = $collegesData[$displayState][$stream] ?? [];
?>

<!DOCTYPE html>
<html lang="gu">
<head>
<meta charset="UTF-8">
<title>Path To Success - Result</title>
<style>
    body { margin:0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; color: #333; }
    
    /* Header Section */
    .top-banner { 
        background: #2d6cdf; 
        color: white; 
        padding: 60px 20px; 
        text-align: center; 
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .top-banner h1 { margin: 0; font-size: 2.5rem; letter-spacing: 1px; }

    .container { max-width: 1100px; margin: -40px auto 50px; padding: 0 20px; }

    /* Info Bar */
    .user-info-bar { 
        background: #eef4ff; 
        padding: 15px 25px; 
        border-radius: 10px; 
        border: 1px solid #d0e1fd;
        color: #2d6cdf;
        font-weight: 600;
        display: flex;
        align-items: center;
        margin-bottom: 25px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    /* Section Cards */
    .content-section { 
        background: white; 
        padding: 30px; 
        border-radius: 15px; 
        margin-bottom: 30px; 
        box-shadow: 0 5px 20px rgba(0,0,0,0.05); 
    }
    .section-title { 
        font-size: 1.25rem; 
        color: #2d6cdf; 
        margin-bottom: 20px; 
        display: flex; 
        align-items: center; 
        font-weight: bold;
    }

    /* Grid Layout */
    .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }

    /* Individual Cards */
    .data-card { 
        border: 1px solid #edf2f7; 
        padding: 25px; 
        border-radius: 12px; 
        background: #fff; 
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .data-card:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 10px 20px rgba(0,0,0,0.08); 
        border-color: #2d6cdf;
    }
    .card-heading { font-size: 1.1rem; font-weight: bold; margin-bottom: 10px; color: #2d3748; line-height: 1.4; }
    .card-subtext { font-size: 0.85rem; color: #718096; margin-bottom: 20px; }

    /* Buttons */
    .btn-action { 
        background: #2d6cdf; 
        color: white; 
        padding: 10px 18px; 
        text-decoration: none; 
        border-radius: 8px; 
        font-weight: 600; 
        text-align: center;
        font-size: 0.9rem;
        transition: background 0.2s;
    }
    .btn-action:hover { background: #1a4da1; }

    /* Expert Guides */
    .expert-card { 
        background: #f8fbff; 
        border-left: 5px solid #2d6cdf; 
        padding: 15px 20px; 
        border-radius: 8px; 
        font-size: 0.95rem;
    }
    .expert-name { font-weight: bold; color: #2d3748; }
</style>
</head>
<body>

<div class="top-banner">
    <h1>Path To Success</h1>
</div>

<div class="container">
    <div class="user-info-bar">
        👋 Hello, <?php echo htmlspecialchars($name); ?> | Location: <?php echo htmlspecialchars($city); ?> (<?php echo $displayState; ?>) | Stream: <?php echo htmlspecialchars($stream); ?>
    </div>

    <div class="content-section">
        <div class="section-title">🎓 Recommended Institutes (After 12th)</div>
        <div class="grid">
            <?php if(!empty($institutes)): ?>
                <?php foreach($institutes as $inst): ?>
                    <div class="data-card">
                        <div>
                            <div class="card-heading"><?php echo $inst['name']; ?></div>
                            <div class="card-subtext">Accredited Institute / University</div>
                        </div>
                        <a href="<?php echo $inst['link']; ?>" target="_blank" class="btn-action">Visit Official Website</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="data-card" style="grid-column: 1/-1; text-align: center;">
                    માફ કરશો, આ રાજ્ય માટે અત્યારે કોઈ માહિતી ઉપલબ્ધ નથી.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="content-section">
        <div class="section-title">💼 Career Options (Without Graduation)</div>
        <div class="grid">
            <div class="data-card">
                <div>
                    <div class="card-heading">Chartered Accountancy (CA)</div>
                    <div class="card-subtext">Start right after 12th</div>
                </div>
                <a href="https://www.icai.org" target="_blank" class="btn-action">ICAI Site</a>
            </div>
            <div class="data-card">
                <div>
                    <div class="card-heading">Company Secretary (CS)</div>
                    <div class="card-subtext">Professional course after 12th</div>
                </div>
                <a href="https://www.icsi.edu" target="_blank" class="btn-action">ICSI Site</a>
            </div>
            <div class="data-card">
                <div>
                    <div class="card-heading">Digital Marketing</div>
                    <div class="card-subtext">Fast-growing skill-based career</div>
                </div>
                <a href="#" class="btn-action">Search Courses</a>
            </div>
        </div>
    </div>

    <div class="content-section">
        <div class="section-title">📞 Expert Guides for You</div>
        <div class="grid">
            <div class="expert-card">
                <div class="expert-name">Dr. Rajesh Sharma</div>
                Career Counselor<br>📞 +91 98765 43210
            </div>
            <div class="expert-card">
                <div class="expert-name">Priya Mehta</div>
                Education Consultant<br>📞 +91 87654 32109
            </div>
            <div class="expert-card">
                <div class="expert-name">Amit Patel</div>
                Industry Expert<br>📞 +91 76543 21098
            </div>
        </div>
    </div>
</div>

</body>
</html>