<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificat de Réussite</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            background: #fff;
            color: #000;
            padding: 0;
            margin: 0;
        }

        .certificate {
            width: 600px;
            height: 600px;
            border: 10px solid #000;
            padding: 20px;
            text-align: center;
            position: relative;
        }

        .certificate .header {
            margin-top: 20px;
        }

        .certificate .header h1 {
            font-size: 50px;
            margin: 0;
            color: #2c3e50;
        }

        .certificate .sub-header {
            margin-top: 10px;
            font-size: 30px;
            color: #34495e;
        }

        .certificate .body {
            margin-top: 40px;
        }

        .certificate .body p {
            font-size: 22px;
        }

        .certificate .body .recipient {
            font-size: 36px;
            margin-top: 10px;
            font-weight: bold;
            text-transform: uppercase;
            color: #e74c3c;
        }

        .certificate .body .description {
            font-size: 24px;
            margin-top: 30px;
            font-style: italic;
        }

        .certificate .body .course {
            font-size: 28px;
            margin-top: 10px;
            font-weight: bold;
            color: #3498db;
        }

        .certificate .footer {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .certificate .footer .date {
            font-size: 20px;
        }

        .certificate .footer .signature {
            text-align: right;
        }

        .certificate .footer .signature img {
            width: 150px;
            height: auto;
        }

        .certificate .footer .signature p {
            font-size: 18px;
            margin: 0;
            border-top: 1px solid #000;
            width: 200px;
            margin-top: 5px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="header">
            <h1>Certificat de Réussite</h1>
        </div>
        <div class="sub-header">
            <p>Ce certificat est décerné à</p>
        </div>
        <div class="body">
            <p class="recipient">{{ $apprenantNom }}</p>
            <p class="description">pour avoir réussi avec succès la formation intitulé</p>
            <p class="course">{{ $quizTitle }}</p>
        </div>
        <div class="footer"> 
            <div class="date">
                <p>Date : {{ $date }}</p>
            </div>
            <div class="signature">
            <img src="{{ asset('storage/imgs/signature.png') }}" alt="Signature">
                <p>Signature</p>
            </div>
        </div>
    </div>
</body>
</html>
