<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="icon" href="/imagens/hydrax/lcf.png" type="image/png" />
  <title>Hydrax - Cadastro de Fornecedor</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/particles.js"></script>
  <style>
    body {
      background: radial-gradient(ellipse at 50% -20%, rgba(32,55,58,.38), transparent 55%), linear-gradient(180deg,#111315,#151719 52%,#101213);
      position: relative;
      font-family: 'Poppins', sans-serif;
      z-index: 1;
    }
    #fornecedor-cadastro label { display: block; margin-bottom: .45rem; color: #d6d3ce; font-size: .82rem; font-weight: 500; }
    #fornecedor-cadastro input:not([type="hidden"]) {
      width: 100%; min-height: 2.9rem; border: 1px solid rgba(255,255,255,.13); border-radius: .8rem;
      background: rgba(17,19,21,.82); padding: .7rem .9rem; color: #f4f1eb; transition: border-color .18s, box-shadow .18s, background-color .18s;
    }
    #fornecedor-cadastro input:focus-visible { outline: 2px solid #e0a443; outline-offset: 2px; border-color: #e0a443; }
    #fornecedor-cadastro input:hover { border-color: rgba(224,164,67,.55); }
    #fornecedor-cadastro input[type="file"]::file-selector-button { border: 0; border-radius: 9999px; background: #d5891b; padding: .5rem .9rem; color: #171412; font-weight: 600; cursor: pointer; }
    body::before {
      content: "";
      position: absolute;
      inset: 0;
      z-index: -2;
      background: linear-gradient(to top, rgba(0, 0, 0, 0.6), transparent 60%);
    }
    #particles-js {
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      z-index: -1;
    }
  </style>
</head>
<body class="min-h-screen overflow-x-hidden text-[#f4f1eb] antialiased">

  <!-- Botão voltar -->
  <a href="{{ route('fornecedores.login') }}"
    class="group fixed top-4 left-4 z-50 flex h-10 w-10 items-center rounded-full border border-white/10 bg-[#202426] text-white overflow-hidden transition-all duration-300 ease-in-out hover:w-28 hover:bg-[#303638] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#e0a443]"
    title="Voltar para o login" aria-label="Botão Voltar">
    <div class="flex items-center justify-center w-10 h-10 shrink-0">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
      </svg>
    </div>
    <span class="ml-2 w-0 group-hover:w-auto opacity-0 group-hover:opacity-100 overflow-hidden whitespace-nowrap transition-all duration-300 ease-in-out">
      Voltar
    </span>
  </a>

  <!-- Container -->
  <div class="flex min-h-screen items-center justify-center px-4 py-20">
    <div id="fornecedor-cadastro" class="w-full max-w-3xl rounded-3xl border border-white/10 bg-[#191c1e]/95 p-5 shadow-[0_24px_80px_rgba(0,0,0,.4)] sm:p-8">

      <!-- Título -->
      <h1
        class="mb-8 text-center text-2xl font-semibold tracking-tight text-white sm:text-3xl">
        Cadastro de Fornecedor
      </h1>

      <!-- Mensagens -->
      @if (session('success'))
        <div role="status" class="mb-4 rounded-xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-100">
          {{ session('success') }}
        </div>
      @endif

      @if (session('error'))
        <div role="alert" class="mb-4 rounded-xl border border-red-400/20 bg-red-400/10 px-4 py-3 text-sm text-red-100">
          {{ session('error') }}
        </div>
      @endif

      @if ($errors->any())
        <div role="alert" class="mb-4 rounded-xl border border-red-400/20 bg-red-400/10 px-4 py-3 text-sm text-red-100">
          <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

<!-- Formulário -->
<form method="POST" action="{{ route('fornecedores.store') }}" enctype="multipart/form-data" class="space-y-4">
  @csrf

  <div class="relative">
    <label class="block text-sm font-medium text-gray-300 drop-shadow-[0_0_2px_rgba(139,92,246,0.4)]">Nome da Empresa</label>
    <input
      type="text"
      name="nome_empresa"
      required
      maxlength="50"
      class="w-full mt-1 px-4 py-2 bg-gray-900/80 text-white/30 hover:text-white focus:text-white border border-[#D5891B] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D5891B] focus:bg-[#2a2a2a]"
    />
  </div>

  <!-- Campo Foto -->
  <div class="relative">
    <label class="block text-sm font-medium text-gray-300 drop-shadow-[0_0_2px_rgba(139,92,246,0.4)]">Foto do Fornecedor</label>
    <input
      type="file"
      name="foto"
      accept="image/*"
      class="w-full mt-1 px-4 py-2 bg-gray-900/80 text-white focus:text-white border border-[#D5891B] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D5891B] file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#14ba88] file:text-white hover:file:bg-[#0f8a66]"
    />
  </div>

  <div class="relative">
    <label class="block text-sm font-medium text-gray-300 drop-shadow-[0_0_2px_rgba(139,92,246,0.4)]">E-mail</label>
    <input
      type="email"
      name="email"
      required
      maxlength="60"
      class="w-full mt-1 px-4 py-2 bg-gray-900/80 text-white/30 hover:text-white focus:text-white border border-[#D5891B] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D5891B] focus:bg-[#2a2a2a]"
    />
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="relative">
      <label class="block text-sm font-medium text-gray-300 drop-shadow-[0_0_2px_rgba(139,92,246,0.4)]">Telefone</label>
      <input
        type="text"
        name="telefone"
        required
        minlength="11"
        maxlength="11"
        class="w-full mt-1 px-4 py-2 bg-gray-900/80 text-white/30 hover:text-white focus:text-white border border-[#D5891B] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D5891B] focus:bg-[#2a2a2a]"
      />
    </div>
    <div class="relative">
      <label class="block text-sm font-medium text-gray-300 drop-shadow-[0_0_2px_rgba(139,92,246,0.4)]">CNPJ</label>
      <input
        type="text"
        name="cnpj"
        required
        minlength="14"
        maxlength="14"
        class="w-full mt-1 px-4 py-2 bg-gray-900/80 text-white/30 hover:text-white focus:text-white border border-[#D5891B] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D5891B] focus:bg-[#2a2a2a]"
      />
    </div>
  </div>

  <!-- Campos de senha lado a lado -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="relative">
      <label class="block text-sm font-medium text-gray-300 drop-shadow-[0_0_2px_rgba(139,92,246,0.4)]">Senha</label>
      <input
        id="password"
        type="password"
        name="password"
        required
        minlength="6"
        class="w-full mt-1 px-4 py-2 bg-gray-900/80 text-white/30 hover:text-white focus:text-white border border-[#D5891B] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D5891B] focus:bg-[#2a2a2a]"
      />
      <button
        type="button"
        onclick="togglepassword('password', this)"
        class="absolute right-3 top-[33px] w-6 h-6"
        aria-label="Mostrar senha"
      >
        <img
          src="/imagens/Post Jif 2025.png"
          alt="Mostrar senha"
          class="w-6 h-6 opacity-40 hover:opacity-80 transition-opacity"
        />
      </button>
    </div>

    <div class="relative">
      <label class="block text-sm font-medium text-gray-300 drop-shadow-[0_0_2px_rgba(139,92,246,0.4)]">Confirme a Senha</label>
      <input
        id="password_confirmation"
        type="password"
        name="password_confirmation"
        required
        minlength="6"
        class="w-full mt-1 px-4 py-2 bg-gray-900/80 text-white/30 hover:text-white focus:text-white border border-[#D5891B] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D5891B] focus:bg-[#2a2a2a]"
      />
      <button
        type="button"
        onclick="togglepassword('password_confirmation', this)"
        class="absolute right-3 top-[33px] w-6 h-6"
        aria-label="Mostrar senha"
      >
        <img
          src="/imagens/Post Jif 2025.png"
          alt="Mostrar senha"
          class="w-6 h-6 opacity-40 hover:opacity-80 transition-opacity"
        />
      </button>
    </div>
  </div>

  <!-- Botão de envio -->
  <button
    type="submit"
    class="group relative mt-2 inline-flex w-full items-center justify-center overflow-hidden rounded-xl bg-[#d5891b] px-5 py-3.5 text-base font-semibold text-[#171412] shadow-lg transition hover:bg-[#e4a642] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#e0a443] focus-visible:ring-offset-2 focus-visible:ring-offset-[#191c1e] active:scale-[.99]"
  >
    <span
      class="absolute inset-0 translate-y-full bg-[#e4a642] transition-transform duration-300 group-hover:translate-y-0"
    ></span>
    <span
      class="absolute right-0 flex items-center justify-start w-10 h-10 duration-300 transform translate-x-full group-hover:translate-x-0 ease"
    >
      <svg
        class="w-5 h-5"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
        xmlns="http://www.w3.org/2000/svg"
      >
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
      </svg>
    </span>
    <span class="relative">Cadastrar</span>
  </button>
</form>

      <p class="text-xs text-center text-gray-400 mt-6">
        Após o cadastro, você receberá um e-mail com a aprovação para vender na plataforma.
      </p>

      <footer class="mt-6 text-center text-xs text-gray-500">
        &copy; 2025 <strong>Hydrax</strong>. Todos os direitos reservados.
      </footer>
    </div>
  </div>

  <div id="particles-js"></div>

  <script>
    particlesJS("particles-js", {
      particles: {
        number: { value: 60, density: { enable: true, value_area: 800 } },
        color: { value: "#000" },
        shape: { type: "polygon", polygon: { nb_sides: 5 } },
        opacity: { value: 0.5, random: false },
        size: {
          value: 4,
          random: true,
          anim: { enable: true, speed: 5, size_min: 0.3, sync: false },
        },
        line_linked: { enable: false },
        move: {
          enable: true,
          speed: 1.5,
          direction: "bottom",
          random: false,
          straight: false,
          out_mode: "out",
          bounce: false,
        },
      },
      interactivity: {
        detect_on: "canvas",
        events: {
          onhover: { enable: true, mode: "repulse" },
          onclick: { enable: true, mode: "repulse" },
          resize: true,
        },
        modes: { repulse: { distance: 100, duration: 0.4 } },
      },
      retina_detect: true,
    });

    function togglepassword(inputId, button) {
      const input = document.getElementById(inputId);
      const icon = button.querySelector("img");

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
