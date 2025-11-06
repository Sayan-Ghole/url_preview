<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Analysis Result</title>
  <style>
    /* Base Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      min-height: 100vh;
      /* display: flex; */
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #141E30, #243B55);
      color: #fff;
    }

    .container {
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      padding: 2.5rem;
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
      max-width: 1000px; /* increased width */
      width: 100%;
      margin-right: 10px;
      animation: fadeIn 1s ease;
    }
    .container2 {
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      padding: 2.5rem;
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
      max-width: 1000px; /* increased width */
      width: 100%;
      margin-left: 10px;
      animation: fadeIn 1s ease;
    }

    h2 {
      margin-bottom: 2rem;
      font-size: 2.2rem;
      font-weight: 600;
      text-align: center;
      background: linear-gradient(90deg, #ff8a00, #e52e71);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    /* Flex container for details and screenshot */
    .content {
      display: flex;
      gap: 2rem;
      align-items: flex-start;
    }

    .result-card {
      flex: 1;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 15px;
      padding: 2rem;
      text-align: left;
      box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.1);
    }

    .result-card p {
      margin: 0.8rem 0;
      font-size: 1.1rem;
      line-height: 1.6;
    }

    .result-card strong {
      color: #ffb703;
    }

    .screenshot {
      flex: 1.2;
    }

    .screenshot h3 {
      margin-bottom: 1rem;
      font-size: 1.3rem;
      font-weight: 500;
    }

    .screenshot img {
      width: 100%;
      border-radius: 15px;
      border: 1px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
    }

    a {
      display: block;
      margin: 2rem auto 0;
      padding: 0.9rem 1.6rem;
      border-radius: 12px;
      font-weight: bold;
      font-size: 1rem;
      text-align: right;
      text-decoration: none;
      background: linear-gradient(135deg, #ff8a00, #e52e71);
      color: #fff;
      margin-bottom: 20px;
      margin-right: 80px;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      width: fit-content;
    }

    a:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(229, 46, 113, 0.4);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
      .content {
        flex-direction: column;
      }
      .container {
        max-width: 95%;
      }
    }
    .sep{
      display: flex;
      margin: 20px;
    }
  </style>
</head>
<body>
    <a href="{{ route('test') }}">🔙 Analyze another URL</a>
<div class="sep">
      <div class="container">
        <h2>📊 Analysis Result</h2>
        <div class="content">
          <div class="result-card">
            <p><strong>URL:</strong> {{ $url }}</p>
            <p><strong>Title:</strong> {{ $title }}</p>
            <p><strong>Description:</strong> {{ $description }}</p>
            <p><strong>Total Images:</strong> {{ $images }}</p>
            <p><strong>Total Links:</strong> {{ $links }}</p>
          </div>
        </div>
      </div>
  <div class="container2">
      @if(isset($screenshot))
    <div class="screenshot">
        <h3>🖼 Screenshot Preview:</h3>
        <img src="{{ $screenshot }}" alt="Website Screenshot">
      </div>
      @endif
    </div>
  </div>

</body>
</html>
