<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>URL Analyzer</title>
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
      display: flex;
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
      max-width: 420px;
      width: 100%;
      text-align: center;
      animation: fadeIn 1s ease;
    }

    h2 {
      margin-bottom: 1rem;
      font-size: 2rem;
      font-weight: 600;
      background: linear-gradient(90deg, #ff8a00, #e52e71);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    input[type="text"] {
      padding: 0.9rem 1rem;
      border: none;
      border-radius: 12px;
      font-size: 1rem;
      color: #fff;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(6px);
      transition: all 0.3s ease;
    }

    input[type="text"]::placeholder {
      color: #ddd;
    }

    input[type="text"]:focus {
      outline: none;
      background: rgba(255, 255, 255, 0.25);
      box-shadow: 0 0 10px rgba(255, 138, 0, 0.5);
    }

    button {
      padding: 1rem;
      font-size: 1rem;
      font-weight: bold;
      border: none;
      border-radius: 12px;
      background: linear-gradient(135deg, #ff8a00, #e52e71);
      color: #fff;
      cursor: pointer;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      position: relative;
      overflow: hidden;
    }

    button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(229, 46, 113, 0.4);
    }

    /* Loader inside button */
    button.loading {
      pointer-events: none;
      color: transparent;
    }

    button.loading::after {
      content: "";
      width: 18px;
      height: 18px;
      border: 3px solid #fff;
      border-top: 3px solid transparent;
      border-radius: 50%;
      position: absolute;
      left: 50%;
      top: 50%;
      transform: translate(-50%, -50%);
      animation: spin 1s linear infinite;
    }

    p.error {
      margin-top: 1rem;
      color: #ff6b6b;
      font-weight: 500;
    }

    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes spin {
      from { transform: translate(-50%, -50%) rotate(0deg); }
      to { transform: translate(-50%, -50%) rotate(360deg); }
    }

    @media (max-width: 500px) {
      .container {
        padding: 2rem;
        max-width: 90%;
      }

      h2 {
        font-size: 1.6rem;
      }
    }
  </style>
  <script>
    function validateForm(event) {
      const urlInput = document.querySelector('input[name="url"]');
      const button = document.querySelector("button");
      const url = urlInput.value.trim();
      const pattern = /^(https?:\/\/)?([\w\d-]+\.)+\w{2,}(\/.*)?$/;

      if (!pattern.test(url)) {
        alert("❌ Please enter a valid URL (e.g., https://example.com)");
        event.preventDefault();
        return false;
      }

      // Add loading spinner
      button.classList.add("loading");
    }
  </script>
</head>
<body>
  <div class="container">
    <h2>🔎 Smart URL Analyzer</h2>
    <form method="POST" action="{{ route('analyze') }}" onsubmit="validateForm(event)">
      @csrf
      <input type="text" name="url" placeholder="https://example.com" required>
      <button type="submit">Analyze</button>
    </form>
    @if(session('error'))
      <p class="error">{{ session('error') }}</p>
    @endif
  </div>
</body>
</html>
