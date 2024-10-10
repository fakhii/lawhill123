<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lawhill - Member</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="others.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <?php include_once 'include/links.php'; ?>
    <link href="assets/swiper/swiper-bundle.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="assets/images/lawhill_icon.ico">
    <style>
        body {
  font-family: 'Times New Roman', sans-serif;
}

/* Specific styling for titles */
h2, h3, h4, h5, h6 {
  font-family: 'Times New Roman', sans-serif;
  font-weight: 700;
}

/* Paragraphs and general text */
p {
  font-family: 'Times New Roman', sans-serif;
  font-weight: 400;
} 
        .header {
            background-color: #2e5072;
            color: white;
            padding: 30px;
            text-align: center;
        }
        .container {
            display: flex;
            flex-wrap: wrap;
            margin: 20px auto;
            max-width: 1200px;
        }
        .profile-left, .profile-right {
            flex: 1;
            padding: 20px;
            margin: 10px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .profile-left img {
            width: 100%;
            border-radius: 8px;
        }
        .tabs {
            display: flex;
            margin-bottom: 20px;
        }
        .tab {
            flex: 1;
            padding: 10px;
            text-align: center;
            cursor: pointer;
            border: 1px solid #2e5072;
            border-radius: 8px 8px 0 0;
            background-color: #f1f1f1;
            transition: background-color 0.3s;
        }
        .tab:hover {
            background-color: #e2e2e2;
        }
        .tab-content {
            border: 1px solid #2e5072;
            border-radius: 0 0 8px 8px;
            padding: 20px;
        }
        .contact-info {
            margin-top: 20px;
            color: #2e5072;
        }

/* General Styling */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Arial', sans-serif;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

/* Flexbox for Layout */
.row {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

/* Image Section (Left Side) */
.image-column {
  flex: 1;
  position: relative;
}

.philosophy-image {
  width: 100%;
  height: auto;
  border-radius: 5px;
}

.navigation {
  position: absolute;
  bottom: 10px;
  left: 10px;
}

.previous, .next {
  color: #000;
  text-decoration: none;
  margin-right: 10px;
}

.previous:hover, .next:hover {
  text-decoration: underline;
}

/* Text Section (Right Side) */
.text-column {
  flex: 1;
  padding-left: 50px;
}

/* Hide and show text content */
.text-item {
  display: none;
  opacity: 0;
  transition: opacity 1s ease;
}

.text-item.active {
  display: block;
  opacity: 1;
}

/* Styling for Headers, Paragraphs, and Buttons */
h3 {
  font-size: 24px;
  color: #2e5072;
  margin-bottom: 10px;
  position: relative;
}

h3::after {
  content: '';
  width: 50px;
  height: 3px;
  background-color: #2e5072;
  display: block;
  margin-top: 5px;
}

h1 {
  font-size: 36px;
  font-weight: bold;
  color: #000;
  margin-bottom: 20px;
}

p {
  font-size: 16px;
  line-height: 1.6;
  margin-bottom: 20px;
}

.read-more-btn {
  display: inline-block;
  padding: 10px 20px;
  background-color: #2e5072;
  color: white;
  text-decoration: none;
  border-radius: 5px;
  font-weight: bold;
}

.read-more-btn:hover {
  background-color: #2e5072;
}

/* Style for Next Text Button */
.next-text-btn {
  display: inline-block;
  padding: 10px 20px;
  background-color: #2e5072;
  color: white;
  text-decoration: none;
  border-radius: 5px;
  font-weight: bold;
  margin-top: 20px;
  cursor: pointer;
  border: none;
}

.next-text-btn:hover {
  background-color: #2e5072;
}

.lifestyle .lifestyle-item {
    position: relative;
    overflow: hidden;
}

.lifestyle .lifestyle-item img {
    transition: 0.5s;
}

.lifestyle .lifestyle-item:hover img {
    transform: scale(1.2);
}

.lifestyle .lifestyle-item .lifestyle-content {
    position: absolute;
    width: 100%; 
    height: 100%; 
    top: 0; 
    left: 0; 
    padding: 20px; 
    display: flex; 
    flex-direction: column; 
    background: rgba(0, 0, 0, 0.3);
    border-radius: 10px;
}
    </style>
</head>
<body>
<?php include_once 'include/top-social.php'; ?>
<?php include_once 'include/header.php'; ?>
<div class="container-fluid">
        <div class="jumbotron jumbotron p-5">
            <div class="container">
                <!-- <h3 class="display-4 text-white text-center p-2">Team member - <span class="text-primary">Dr. Erasmo Nyika</span></h3> -->
                <p class="lead text-white text-center"><a href="index.php" class="text-decoration-none text-white">Home</a> / <a href="team.php" class="text-decoration-none text-white">Team</a> / <a href="erasmon_details.php" class="text-decoration-none">Dr. Erasmo Nyika</a></p>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="profile-left">
            <img src="assets/images/members/a.png" alt="Dr. Erasmo Nyika">
            <h3>Contact Information</h3>
            <div class="contact-info">
                <p><strong>Office - General:</strong> <a href="tel:+255222700594">+255 (0) 222 700 594</a></p>
                <p><strong>Office - Direct:</strong> <a href="tel:+255222700591">+255 (0) 222 700 591</a></p>
                <p><strong>Mobile:</strong> <a href="tel:+255759247118">+255 (0) 759 247 118</a></p>
                <p><strong>Email:</strong> <a href="mailto:erasmo@lawhill.co.tz">erasmo@lawhill.co.tz</a></p>
                <p><strong>Location:</strong> Dar es Salaam, Tanzania</p>
            </div>
        </div>

        <div class="profile-right">
            <h2>About Dr. Erasmo Nyika</h2>
            <p>Dr. Erasmo Nyika is a Principal Partner and our Head of Taxation, Energy, Mining and Government Relations practice...</p>
            <div class="tabs">
                <div class="tab" onclick="showTab('bio')">Biography</div>
                <div class="tab" onclick="showTab('experience')">Experience</div>
                <div class="tab" onclick="showTab('credentials')">Credentials</div>
            </div>
            <div class="tab-content" id="bio">
            <p style="text-align: justify;">Dr. Erasmo Nyika is a Principal Partner and our Head of Taxation, Energy, Mining and Government Relations practice. 
                                        Erasmo’s outstanding experience includes the areas of tax laws including corpore income tax;
                                        indirect taxes such as Value Added Tax (VAT) and Excise Duty; Capital Gains Tax (CGT); 
                                        import duties (classification and valuation of imported goods); Transfer Pricing; tax controversies, 
                                        and other fiscal statutes. He possesses unrivalled knowledge and skills in Oil and Gas upstream, midstream,
                                        and downstream regulatory and fiscal frameworks; acquisition of mining rights and compliance requirements. 
                                        Erasmo’s vast experience extends to corporate financing, corporate reorganisation and restructuring, 
                                        exchange control, export finance, funding, general banking and commercial including derivative transactions, rulings.
                                        Investor-government relations being one of the critical aspects in running successful business ventures,
                                        Erasmo possess unique and cordial relationships with the key regulatory bodies thereby proving soft 
                                        landings for present and prospective investors.</p><br>
            </div>
            <div class="tab-content" id="experience" style="display:none;">
            <ul type="square" style="color: #2e5072;">
                <li>JSC Atomredmetzoloto (ARMZ)<br>
                    <span class="text-dark">Successfully advised and represented ARMZ, a uranium exploration 
                        company and subsidiary Uranium One Inc., in resolving tax controversies relating to
                        Capital Gains Tax of $196m and Stamp Duty of $ 9.8m.
                    </span>
                </li>
                <li>Vodacom Group Limited<br>
                    <span class="text-dark">Provided tax planning advice for Vodacom Group Limited on its acquisition of 26.6% 
                        shareholding interest in Vodacom Tanzania PLC from Mirambo Limited at a consideration of $250m.
                        The advice related to Capital Gains and Stamp Duty implications on the sale of shares listed with 
                        the Dar es Salaam Stock Exchange (DSE).
                    </span>
                </li>
                <li>Mirambo Limited<br>
                    <span class="text-dark">Provided tax planning advice for Mirambo Limited on its disposal of 26.6% shareholding interest 
                        in Vodacom Tanzania PLC, and successfully represented the company in its Capital Gains Tax and Stamp Duty
                        controversies of $63.5m on disposal of the shares listed at Dar es Salaam Stock Exchange (DSE).
                    </span>
                </li>
                <li>Vodacom Tanzania PLC<br>
                    <span class="text-dark">Provided pieces of tax advices to Vodacom Tanzania PLC on various related party transactions and
                        their implications from a Transfer Pricing and other complex commercia arrangements looking at their corporate tax,
                        withholding tax, valued added tax, and excise duty implications.
                    </span>
                </li>
                <li>Vodacom Tanzania PLC<br>
                    <span class="text-dark">Successfully representing Vodacom Tanzania PLC in closing numerous tax controversies worthy more
                        than $200m (involving corporate income taxes; value added tax; excise duty; withholding taxes and Transfer Pricing 
                        adjustments) before the Tanzania Revenue Authority, Tax Revenue Appeals Board, Tax Revenue Appeals Tribunal, and 
                        the Court of Appeal of Tanzania.
                    </span>
                </li>
                <li>Vodacom Tanzania PLC<br>
                    <span class="text-dark">Conducted legal and tax due diligence of Smile Communications Tanzania Limited and advised Vodacom
                        Tanzania PLC it its acquisition of 100% issued share capital. The transaction involved the sale of Smile Telecoms
                        Holdings Limited and Smile Telecoms IP Limited shares in Smile Communications Tanzania Limited to Vodacom
                        Tanzania PLC.
                    </span>
                </li>
                <li>Tembo Nickel Corporation Limited<br>
                    <span class="text-dark">Advised Tembo Nickel Corporation Limited on tax implications of the Management and
                        Technical Support Agreement to be entered with Kabanga Nickel Limited, specifically looking at its 
                        compliance with the transfer pricing regulations.
                    </span>
                </li>
                <li>Williamson Diamonds Limited<br>
                    <span class="text-dark">Advising and representing Williamson Diamonds Limited in its various corporate income taxes;
                        withholding taxes, value added tax and import duties controversies before the Tanzania Revenue Authority;
                        Tax Revenue Appeals Board, Tax Revenue Appeals Tribunal, and the Court of Appeal of Tanzania.
                    </span>
                </li>
                <li>RAKGas LLC<br>
                    <span class="text-dark">Advised and successfully represented RAKGas LLC, an IOC, having three subsidiaries in Tanzania,
                        in resolving Capital Gains Tax and Stamp Duty controversies of $9.5m arising from the Farm-out Agreement of its 
                        25% interest in the Nyuni Development License under the Nyuni Production Sharing Agreement.
                    </span>
                </li>
                <li>RAKGas Zanzibar Limited<br>
                    <span class="text-dark">Advised RAKGas Zanzibar Limited on the terms of the Production Sharing Agreements signed with
                        the Revolutionary Government of Zanzibar with respect to the exploration of the Pemba Contract Area.
                    </span>
                </li>
                <li>Ras Al Khaimah Gas Tanzania Limited<br>
                    <span class="text-dark">Represented and advised the company in its various tax audit done by the Tanzania Revenue
                        Authority and successfully addressed significant amount of queries which resulted into mitigating tax exposures
                        from $2.5m to $140,000.
                    </span>
                </li>
                <li>Upekee Lodges Limited<br>
                    <span class="text-dark">Advised Upekee Lodges Limited and Export Holding Limited in the Share Purchase Transaction 
                        for the sale of 767,810 ordinary shares held in Upekee Lodges Limited to Tourism Promotion Services (T) Limited 
                        (TPST), and successfully assisted the companies to effect the transfer and register with the Companies Registry.
                    </span>
                </li>
                <li>NCBA Group PLC<br>
                    <span class="text-dark">Advised NCBA Group Limited in its acquisition of seven (7) minority shareholders’ shares held
                        in NCBA Bank Tanzania Limited to NCBA Group Limited, and successfully represented the company in computation and
                        declarations of gains and securing tax clearance certificates for the acquisitions.
                    </span>
                </li>
                <li>NCBA Bank Tanzania Limited<br>
                    <span class="text-dark">Advised and represented NCBA Bank Tanzania Limited in closing its all its open tax controversies
                        for various years, and successfully mitigated the tax exposures from more than TZS 15b to only TZS 1.9b,
                        consequently assisted the Bank to report remarkable success for the year of income 2023.
                    </span>
                </li>
                <li>NCBA Bank Tanzania Limited<br>
                    <span class="text-dark">Advised and successfully represented NCBA Bank Tanzania Limited in its Capital Gains Tax
                        controversy of TZS 19.6b arising from the sale of 100% shares held by NCBA Bank Kenya Limited and CBA Capital
                        Limited in Commercial Bank of Africa (Tanzania) Limited.
                    </span>
                </li>
                <li>Bayport Finance Services (T) Limited<br>
                    <span class="text-dark">Advised and successfully represented the company in its Transfer Pricing, PAYE and SDL 
                        controversies before the Tanzania Revenue Authority, Tax Revenue Appeals Board and Tax Revenue Appeals Tribunal, 
                        where, both the Board and Tribunal ruled in the company’s favour in all the disputes worthy TZS 16.5b.
                    </span>
                </li>
                <li>Bayport Finance Services (T) Limited<br>
                    <span class="text-dark">Advised and acted successfully for the company in its Share Buyback Transaction worthy
                        $3.2m involving the exit of its two shareholders.
                    </span>
                </li>
                <li>CRJE Estate Limited<br>
                    <span class="text-dark">Advised and successfully represented CRJE Estate Limited, a construction company before
                        the Tax Revenue Appeals Board, Tax Revenue Appeals Tribunal, and the Court of Appeal of Tanzania in a TZS 2.2b 
                        assessment on short levied import duties.
                    </span>
                </li>
                <li>Augusta Energy Tanzania Limited<br>
                    <span class="text-dark">Advised and successfully represented Augusta Energy Tanzania Limited before the Commissioner General,
                        TRA, in its TZS 5.7 billion Corporate Tax assessed on the Permanent Establishment basis; VAT; PAYE and SDL tax controversies.
                    </span>
                </li>
                <li>Tanruss Investments Limited T/A Dar es Salaam Serena Hotel<br>
                    <span class="text-dark">Advising and representing Dar es Salaam Serena Hotel in tax disputes involving the disallowance of more
                        than TZS 80 billion transfer pricing disputes; value added tax and withholding taxes.
                    </span>
                </li>
                <li>Mirambo Mining Limited<br>
                    <span class="text-dark">Advised Mirambo Mining Limited in its acquisition of 100 issued share capital in Intra Energy
                        Tanzania Limited.
                    </span>
                </li>
                <li>Corporate Insolvency Assignments<br>
                    <span class="text-dark">Appointed as Liquidator to undertake orderly dissolution of various companies and organizations
                        including Gateways Communications Tanzania Limited; Vodacom Tanzania Limited (Zanzibar Subsidiary); Shared Networks 
                        Tanzania Limited; M-Pesa Trust Limited; Brookside Diary Tanzania Limited; and Vodacom Foundation.
                    </span>
                </li>
            </ul>
            </div>
            <div class="tab-content" id="credentials" style="display:none;">
                <ul>
                    <li>Doctor of Philosophy in Laws (Ph.D.), University of Aberdeen, Scotland, UK.</li>
                    <li>Master of Laws (LL.M.), University of Dar es Salaam, Tanzania.</li>
                    <li>Bachelor of Laws (LL.B.), University of Dar es Salaam, Tanzania.</li>
                    <li>Postgraduate Diploma in Legal Practice (PGDLP), the Law School of Tanzania, Dar es Salaam, Tanzania.</li>
                    <li>Admitted as an Advocate in Tanzania Mainland and Zanzibar.</li>
                </ul>
            </div>
            <button class="btn btn-dark" style="background-color: #2e5072; margin-top: 20px;">Contact Dr. Nyika</button>
        </div>
    </div>

    <section id="call-to-action" class="call-to-action">
      <div class="container" data-aos="fade-up">
        <!-- Events & News Section -->
  <section class="py-3 py-md-5 py-xl-8">
    <div class="mt-1 lifestyle">
      <div class="row g-4">
        <!-- Event Item 1 -->
        <div class="col-lg-4 col-md-3 col-sm-12">
          <div class="lifestyle-item rounded">
            <img src="assets/images/others/1.jpg" class="img-fluid w-100 rounded" alt="Event Title 1">
            <div class="lifestyle-content">
              <div class="mt-auto">
                <a href="taxation.php" class="h4 text-white link-hover text-decoration-none">Event Title 1</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Event Item 2 -->
        <div class="col-lg-4 col-md-3 col-sm-12">
          <div class="lifestyle-item rounded">
            <img src="assets/images/others/2.jpg" class="img-fluid w-100 rounded" alt="Event Title 2">
            <div class="lifestyle-content">
              <div class="mt-auto">
                <a href="oil.php" class="h4 text-white link-hover text-decoration-none">Event Title 2</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Event Item 3 -->
        <div class="col-lg-4 col-md-3 col-sm-12">
          <div class="lifestyle-item rounded">
            <img src="assets/images/others/3.jpg" class="img-fluid w-100 rounded" alt="Event Title 3">
            <div class="lifestyle-content">
              <div class="mt-auto">
                <a href="corporate.php" class="h4 text-white link-hover text-decoration-none">Event Title 3</a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

      </div>
    </section>

    <section class="philosophy-section">
        <h4 class="text-center">Our Integrity</h4>
        <div class="container">
            <div class="row">
                <!-- Image Section -->
                <div class="image-column">
                    <img src="assets/images/others/aaa.jpg" alt="Team Image" class="philosophy-image" />
                </div>

                <!-- Text Section -->
                <div class="text-column">
                    <div class="text-content" id="textContent">
                        <!-- Philosophy Content (default) -->
                        <div class="text-item active">
                            <h3>Our Philosophy</h3>
                            <h1>Putting Ourselves in Our Client’s Shoes!</h1>
                            <p>Putting ourselves in our clients’ shoes and striving at meeting our clients’ expectation. Our team always strives at exceeding our clients’ expectations by providing accurate, timely and services at international standards.<br>
                                We take ownership of your legal affairs pertaining to your businesses and in so doing, we indirectly take ownership of your businesses. By putting ourselves in your shoes, we own the process and the output, this gives us a rare opportunity of understanding your needs and strive at ensuring that they are realized in the most cost-effective way.<br>
                                At LAWHILL, you will be accorded with the best services that drive our team’s vision.</p>
                            <!-- <a href="#" class="read-more-btn">Read More →</a> -->
                        </div>

                        <!-- Quality Control Content -->
                        <div class="text-item">
                            <h3>Our Quality Control</h3>
                            <h1>Ensuring High Standards.</h1>
                            <p>Dr. Erasmo is tasked with the overall overseeing of the quality of outputs generated by the Firm’s professional and non-professional workforce. In practice, all complex and legal assignments, especially those involving contentious matters, the responsible Partner subjects all correspondences with clients and court documents to a process of quality control before being sent out.<br><br>
                                As a professional rule, LAWHILL acts on actual or potential conflict of interest in servicing clients. If a possible conflict is likely to arise, it will be up to the Firm, taking account of 
                                legal constraints, applicable professional rules and other clients’ interests and wishes, to decide whether it may properly act for both parties, 
                                for one only, or for neither of them.</p>
                            <!-- <a href="#" class="read-more-btn">Read More →</a> -->
                        </div>

                        <!-- Customer Care Content -->
                        <div class="text-item">
                            <h3>Customer Care & Grievances</h3>
                            <h1>Your Satisfaction is Our Priority.</h1>
                            <p>Our Attorneys can be reached at short notices and would effectively and efficiently serve clients as required. The Firm periodically updates clients on laws/regulations and recent court decisions affecting their particular industries as part of value addition.<br><br>
                                Whenever a client feels aggrieved, the Firm’s policy is to urge the client initially raise the matter with the person(s) concerned, and if the client is unwilling to speak to the person(s) concerned - clients can contact the person with overall responsibility for the matter. If the client is still dissatisfied, they can opt to contact the Firm’s Our Client Champion, Dr. Erasmo Nyika. Where the cause of complaint is the Firm’s Our Client Champion, then clients can take up their matter with any of the other partners.<br><br>
                                In the event, clients are still not satisfied; they have the right to complain to the Tanganyika Law Society. However, the Tanganyika Law Society generally requires that a client should try to resolve a complaint they have with the firm before contacting the Tanganyika Law Society.</p>
                            <!-- <a href="#" class="read-more-btn">Read More →</a> -->
                        </div>
                    </div>

                    <!-- Add Next Button for Manual Text Switch -->
                    <button class="next-text-btn" id="nextTextBtn">Next</button>
                </div>
            </div>
        </div>
    </section>

    <script>
        function showTab(tabName) {
            const contents = document.querySelectorAll('.tab-content');
            contents.forEach(content => content.style.display = 'none');
            document.getElementById(tabName).style.display = 'block';
        }
    </script>
    <section class="footer mt-2" style="background-color: #2e5072">
        <div class="row">
            <?php require("include/footer.php"); ?>
        </div>
    </section>

        <script>
            const textItems = document.querySelectorAll('.text-item');
            let currentIndex = 0;

            // Function to rotate the text items automatically every 30 seconds
            function rotateText() {
                textItems[currentIndex].classList.remove('active');
                currentIndex = (currentIndex + 1) % textItems.length;
                textItems[currentIndex].classList.add('active');
            }

            // Rotate text every 30 seconds automatically
            const autoRotate = setInterval(rotateText, 15000);

            // Function to manually rotate text when "Next" button is clicked
            document.getElementById('nextTextBtn').addEventListener('click', function() {
                // Clear the auto-rotation interval when the button is clicked
                clearInterval(autoRotate);

                // Call the rotateText function to manually switch to the next item
                rotateText();
            });
        </script>

    <script src="assets/swiper/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
	<script> AOS.init(); </script>
    <?php include_once 'include/scripts.php'; ?>
</body>
</html>
