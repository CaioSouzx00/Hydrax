<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" href="/imagens/hydrax/lch.png" type="image/png" />
  <title>Hydrax - Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    input { border-radius: .75rem !important; border-color: rgba(255,255,255,.14) !important; background-color: rgba(17,19,21,.75) !important; }
    input:focus-visible { outline: 2px solid #e0a443; outline-offset: 2px; }
  </style>
</head>

<body class="min-h-screen m-0 p-0 overflow-x-hidden bg-[#111315] text-white font-sans antialiased bg-[radial-gradient(ellipse_at_15%_10%,rgba(32,55,58,.42),transparent_45%),linear-gradient(145deg,#111315,#181a1c_60%,#101213)]">


<a href="{{ route('home') }}"
  class="group fixed top-4 left-4 z-50 flex h-10 w-10 items-center rounded-full border border-white/10 bg-[#202426] text-white overflow-hidden transition-all duration-300 ease-in-out hover:w-28 hover:bg-[#303638] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#e0a443]"
   title="Voltar para Início" aria-label="Botão Voltar">

  <!-- Ícone sempre visível e centralizado -->
  <div class="flex items-center justify-center w-10 h-10 shrink-0">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
    </svg>
  </div>

  <!-- Texto invisível até o hover, mas com espaço reservado -->
  <span class="ml-2 w-0 group-hover:w-auto opacity-0 group-hover:opacity-100 overflow-hidden whitespace-nowrap transition-all duration-300 ease-in-out">
    Voltar
  </span>
</a>



  <!-- Container Principal -->
<div class="flex min-h-screen w-full items-center justify-center px-4 py-10 sm:py-12">
  <main class="relative flex min-h-[min(90vh,820px)] w-full max-w-6xl flex-col overflow-hidden rounded-3xl border border-white/10 bg-[#191c1e]/90 p-3 shadow-[0_24px_80px_rgba(0,0,0,.4)] backdrop-blur-md sm:p-5 lg:flex-row lg:p-6">

    <!-- Imagem -->
    <div class="hidden lg:flex w-1/2 items-center justify-center rounded-md bg-cover bg-center shadow-[0_4px_20px_rgba(84,36,9,0.3)] relative"
         style="background-image: url('/imagens/hydrax/lebronn20.jpeg');">
      <img src="/imagens/hydrax/HYDRA’x.png" alt="Logo Hydrax"
           class="absolute top-2 left-2 w-52 h-auto select-none pointer-events-none" />
    </div>

    <!-- Área de Login -->
    <div class="w-full lg:w-1/2 bg-[#151719] rounded-2xl flex items-center justify-center p-6 sm:p-8">
      <section class="p-4 sm:p-8 rounded-3xl w-full max-w-sm text-left">

        <div class="text-center max-w-md mx-auto space-y-3">
          <h2 class="text-sm text-[#f4b864]">Seja bem-vindo à</h2>
          <h1 class="text-3xl sm:text-4xl font-[Orbitron] font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-[#d5891b] via-[#7f3a0e] to-white bg-[length:200%_200%] bg-left hover:bg-right transition-all duration-700 ease-in-out drop-shadow-2xl">
            Hydrax
          </h1>
          <h3 class="text-xs sm:text-sm text-gray-300">
            Acompanhe lançamentos em tempo real e descubra os tênis esportivos mais desejados do mercado.
          </h3>
        </div>

        <div class="h-5"></div>

        @if ($errors->any())
        <div class="text-center bg-red-500/50 text-white p-4 mb-6 rounded border-2 border-red-500">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('login.process') }}" class="space-y-4 mt-6">
          @csrf
          <div class="flex items-center space-x-3">
            <img src="/imagens/Post Jif 2025/4.png" alt="Ícone de e-mail" class="w-5 h-5">
            <input type="email" name="email" required placeholder="E-mail"
                   class="h-11 px-4 rounded-md border border-[#7f3a0e] bg-[#17110d]/40 text-white placeholder-gray-300 text-sm w-full focus:outline-none focus:ring-2 focus:ring-[#e29b37]">
          </div>

          <div class="flex items-center space-x-3 relative">
            <img src="/imagens/Post Jif 2025/5.png" alt="Ícone de senha" class="w-5 h-5">
            <input type="password" name="password" id="password" required placeholder="password"
                   class="h-11 px-4 pr-10 rounded-md border border-[#7f3a0e] bg-[#17110d]/40 text-white placeholder-gray-300 text-sm w-full focus:outline-none focus:ring-2 focus:ring-[#e29b37]">
            <button type="button" onclick="togglepassword()" class="absolute right-3 top-2 w-6 h-7">
              <img src="/imagens/Post Jif 2025.png" alt="Mostrar password" id="eye-icon" class="w-6 h-6 opacity-40 hover:opacity-80 transition-opacity">
            </button>
          </div>

          <div class="flex flex-col sm:flex-row justify-between items-center text-sm gap-2">
            <a href="{{ route('password.esqueciSenhaForm') }}" class="text-[#d5891b] hover:text-[#7f3a0e] transition">Esqueceu sua senha?</a>
            <button type="submit"
                    class="relative px-5 py-2 border-2 border-[#d5891b] text-[#e29b37] rounded-xl hover:text-white hover:bg-[#7f3a0e] hover:border-[#7f3a0e] transition-all duration-300">
              Entrar
            </button>
          </div>
        </form>

<a href="/auth/google"
   class="relative w-full flex items-center justify-center gap-3 py-3 px-4 mt-2
          rounded-xl border border-[#ffffff30] bg-[#ffffff10] backdrop-blur-md
          text-white font-semibold
          hover:bg-[#ffffff15]
          transition-all duration-300">

    <!-- Glow interno suave -->
    <span class="absolute inset-0 rounded-xl pointer-events-none
                 bg-gradient-to-r from-[#ffffff15] to-transparent"></span>

    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
         class="w-5 h-5 drop-shadow-[0_0_2px_#000]" alt="Google">

    <span class="text-white tracking-wide">
        Entrar com Google
    </span>
</a>



        <div class="mt-4 text-sm text-center">
          <p>Não possui conta?
            <a href="{{ route('usuarios.create') }}" class="text-[#d5891b] hover:text-[#7f3a0e] transition">Cadastrar</a>
          </p>
        </div>

        <footer class="mt-10 text-center text-xs text-white/60 transition duration-300 hover:text-[#e0a443]">
          &copy; 2025 <strong>Hydrax</strong> - Todos os direitos reservados
        </footer>

      </section>
    </div>
  </main>
</div>


  <script>
    function togglepassword() {
      const input = document.getElementById("password");
      const icon = document.getElementById("eye-icon");

      if (input.type === "password") {
        input.type = "text";
        icon.src = "/imagens/Post Jif 2025 (2).png";
        icon.alt = "Ocultar senha";
      } else {
        input.type = "password";
        icon.src = "/imagens/Post Jif 2025.png";
        icon.alt = "Mostrar senha";
      }
    }
  </script>
</body>
</html>
