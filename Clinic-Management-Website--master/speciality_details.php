<?php
include 'head.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Speciality Details</title>
    <link rel="stylesheet" href="style.css">
    <style>
              body {
            background-color: #f5e6d3;; /* Change this color as needed */
            color: white;
            margin: 0;
            font-family: Arial, sans-serif;
        }
    </style>
         
    <script>
        function loadSpeciality() {
            const urlParams = new URLSearchParams(window.location.search);
            const speciality = urlParams.get("speciality");

            const specialities = {
                 "Asthma": {
                    "description": "Asthma is a chronic respiratory condition that causes inflammation and narrowing of the airways, leading to difficulty in breathing. Ayurveda treats asthma by focusing on balancing the 'Kapha' dosha, detoxification, and strengthening the lungs.",
                    "image": "images/Asthma.jpg",
                    "causes": "Pollution, allergens, genetic factors, respiratory infections, smoking, and stress.",
                    "symptoms": "Wheezing, shortness of breath, chest tightness, coughing, and increased mucus production.",
                    "treatment": "Ayurvedic herbs such as Vasaka, Yashtimadhu, and Tulsi help reduce inflammation and improve lung function. Panchakarma therapy, herbal steam inhalation, and dietary modifications are also beneficial.",
                    "lifestyle": "Practice pranayama (breathing exercises), avoid exposure to smoke and dust, maintain a healthy diet, and consume warm herbal teas."
                },
                "Piles": {
                    "description": "Piles, or hemorrhoids, are swollen veins in the rectal area that cause discomfort and bleeding. Ayurveda classifies piles under 'Arsha' and treats it with natural remedies to improve digestion and reduce inflammation.",
                    "image": "images/piles.jpg",
                    "causes": "Chronic constipation, low-fiber diet, excessive straining during bowel movements, obesity, and prolonged sitting.",
                    "symptoms": "Painful swelling around the anus, bleeding during bowel movements, itching, and discomfort.",
                    "treatment": "Triphala churna, aloe vera, and turmeric help relieve symptoms. Ayurvedic therapies like Kshara Sutra (medicated thread therapy) provide effective treatment.",
                    "lifestyle": "Increase fiber intake, drink plenty of water, avoid spicy foods, and engage in regular physical activity."
                },
    "Liver and Kidney Diseases": {
        "description": "Ayurvedic therapies to detoxify and rejuvenate the liver and kidneys naturally.",
        "image": "images/liver_kidney.jpg",
        "causes": "Excess alcohol consumption, infections, high-fat diet, diabetes, and medication overuse.",
        "symptoms": "Fatigue, swelling in legs, nausea, loss of appetite, yellowing of skin and eyes (jaundice), dark urine.",
        "treatment": "Herbal tonics like Punarnava, Gokshura, and Bhumiamalaki; Panchakarma detox therapies.",
        "lifestyle": "Drink herbal teas (like dandelion root and coriander), avoid processed and fried foods, stay hydrated, and include turmeric and Amla in diet."
    },
    "Thyroid Problems": {
        "description": "Ayurvedic remedies to restore hormonal balance and improve thyroid function.",
        "image": "images/thyroid.jpg",
        "causes": "Iodine deficiency, autoimmune diseases, hormonal imbalance, poor metabolism, high stress levels.",
        "symptoms": "Weight fluctuations, chronic fatigue, dry skin, hair thinning, mood swings, cold sensitivity.",
        "treatment": "Ashwagandha, Guggul, Kanchanar Guggulu, and Brahmi to regulate thyroid function.",
        "lifestyle": "Follow a nutritious diet rich in selenium and zinc, manage stress with meditation and yoga, ensure daily exposure to morning sunlight."
    },
    "Joint and Back Pain": {
        "description": "Ayurvedic therapies for effective pain relief, improved mobility, and long-term joint health.",
        "image": "images/condi1.jpg",
        "causes": "Aging, poor posture, arthritis, injuries, obesity, lack of movement.",
        "symptoms": "Joint stiffness, swelling, pain, reduced flexibility, difficulty in movement.",
        "treatment": "Ayurvedic oils like Mahanarayan oil, Abhyanga massage, Panchakarma therapies (Basti and Swedana).",
        "lifestyle": "Regular stretching, warm herbal baths, maintain proper posture, include anti-inflammatory foods like ginger and turmeric."
    },
    "Skin Diseases": {
        "description": "Natural Ayurvedic treatments to achieve clear, healthy, and glowing skin.",
        "image": "images/condi4.jpg",
        "causes": "Allergies, pollution, poor digestion, stress, excessive use of chemicals, hormonal imbalance.",
        "symptoms": "Itching, redness, dryness, rashes, acne, pigmentation issues.",
        "treatment": "Herbal pastes with Neem, Turmeric, Aloe Vera, Sandalwood; detox therapies like Virechana and Rakta Mokshana.",
        "lifestyle": "Avoid junk food, use natural skincare products, maintain hydration, eat antioxidant-rich foods."
    },
    "PCOD and PCOS": {
        "description": "Ayurvedic approach to restore hormonal balance and improve menstrual health.",
        "image": "images/pcod_pcos.jpg",
        "causes": "Hormonal imbalance, insulin resistance, stress, obesity, genetics.",
        "symptoms": "Irregular periods, weight gain, acne, excessive hair growth, mood swings, infertility issues.",
        "treatment": "Herbal supplements like Shatavari, Ashoka, Lodhra; detox therapies like Udwartana and Vamana.",
        "lifestyle": "Regular exercise (yoga, walking), balanced diet with fiber-rich foods, reduce sugar intake, practice stress management techniques."
    },
    "Stroke Treatment": {
        "description": "Comprehensive Ayurvedic rehabilitation to aid stroke recovery and overall well-being.",
        "image": "images/stroke.jpg",
        "causes": "Hypertension, diabetes, high cholesterol, smoking, sedentary lifestyle.",
        "symptoms": "Paralysis, difficulty speaking, dizziness, lack of coordination, memory issues.",
        "treatment": "Herbal medicines like Brahmi, Ashwagandha, Medhya Rasayanas; Panchakarma therapies like Nasya and Abhyanga.",
        "lifestyle": "Follow a low-fat diet, stay active, practice Pranayama and meditation, avoid smoking and alcohol."
    },
    "Kidney Stone": {
        "description": "Ayurvedic solutions for kidney stone removal and prevention.",
        "image": "images/kidney_stone.jpg",
        "causes": "Dehydration, high calcium or oxalate intake, genetic factors, lack of water consumption.",
        "symptoms": "Severe pain in the lower abdomen, blood in urine, nausea, frequent urination.",
        "treatment": "Herbs like Pashanbheda, Gokshura, Varuna; Ayurvedic diuretics and cleansing therapies.",
        "lifestyle": "Drink plenty of water, reduce salt and sugar intake, consume citrus fruits, avoid excessive calcium supplements."
    },
    "Varicose Veins": {
        "description": "Ayurvedic therapies to improve vein health, reduce pain, and boost circulation.",
        "image": "images/varicose_veins.jpg",
        "causes": "Weak vein walls, obesity, prolonged standing or sitting, lack of exercise.",
        "symptoms": "Swollen and twisted veins, leg pain, heaviness, itching, discoloration of skin.",
        "treatment": "Herbal oils like Sahacharadi Thailam, leech therapy (Raktamokshana), Ayurvedic tonics for vein strengthening.",
        "lifestyle": "Regular walking, elevate legs while resting, avoid prolonged sitting or standing, wear compression stockings if needed."
    }
            };

            if (specialities[speciality]) {
                document.getElementById("speciality-title").innerText = speciality;
                document.getElementById("speciality-description").innerText = specialities[speciality].description;
                document.getElementById("speciality-image").src = specialities[speciality].image;
                document.getElementById("speciality-causes").innerText = specialities[speciality].causes;
                document.getElementById("speciality-symptoms").innerText = specialities[speciality].symptoms;
                document.getElementById("speciality-treatment").innerText = specialities[speciality].treatment;
                document.getElementById("speciality-lifestyle").innerText = specialities[speciality].lifestyle;
            } else {
                document.getElementById("speciality-title").innerText = "Speciality Not Found";
                document.getElementById("speciality-description").innerText = "Please select a valid speciality.";
                document.getElementById("speciality-image").style.display = "none";
            }
        }
    </script>
</head>
<body onload="loadSpeciality()">
    <div class="speciality-container">
        <h2 id="speciality-title"></h2>
        <img id="speciality-image" src="" alt="Speciality Image">
        <p><strong>Description:</strong> <span id="speciality-description"></span></p>
        <p><strong>Causes:</strong> <span id="speciality-causes"></span></p>
        <p><strong>Symptoms:</strong> <span id="speciality-symptoms"></span></p>
        <p><strong>Treatment:</strong> <span id="speciality-treatment"></span></p>
        <p><strong>Lifestyle Changes:</strong> <span id="speciality-lifestyle"></span></p>
        <a href="javascript:history.back()" class="back-button">⬅ Back</a>
    </div>
</body>
</html>

<?php
include 'footer.php';
?>

