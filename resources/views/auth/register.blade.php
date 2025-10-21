{{-- <x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
                autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="cpf" :value="__('CPF')" />
            <x-text-input id="cpf" class="block mt-1 w-full" type="text" name="cpf" :value="old('cpf')"
                required />
            <x-input-error :messages="$errors->get('cpf')" class="mt-2" />

        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}

<x-layout pageTitle="Cadastrar" :fullScreen="true">
  <div class="register-container">
    <div class="brand-section">
      <div class="brand-logo">PRO ODONTO</div>
      <div class="brand-subtitle">Clínica Odontológica</div>
      <div class="brand-icon"><i class="fas fa-tooth"></i></div>
      <div class="brand-description">
        Junte-se ao nosso sistema de gestão odontológica.
      </div>
    </div>

    <div class="register-section">
      <h2 class="register-title">Criar Conta</h2>

      <form id="registerForm" method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
          <label for="name">Nome Completo</label>
          <div class="input-with-icon">
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Digite seu nome completo" required>
            <i class="fas fa-user input-icon"></i>
          </div>
          @error('name') <div class="error-message" style="display:block">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label for="cpf">CPF</label>
          <div class="input-with-icon">
            <input type="text" id="cpf" name="cpf" value="{{ old('cpf') }}" placeholder="Digite seu CPF" required>
            <i class="fas fa-id-card input-icon"></i>
          </div>
          @error('cpf') <div class="error-message" style="display:block">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label for="email">E-mail</label>
          <div class="input-with-icon">
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Digite seu e-mail" required>
            <i class="fas fa-envelope input-icon"></i>
          </div>
          @error('email') <div class="error-message" style="display:block">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label for="password">Senha</label>
          <div class="input-with-icon">
            <input type="password" id="password" name="password" placeholder="Crie uma senha" required>
            <i class="fas fa-lock input-icon"></i>
          </div>
          @error('password') <div class="error-message" style="display:block">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label for="password_confirmation">Confirmar Senha</label>
          <div class="input-with-icon">
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirme sua senha" required>
            <i class="fas fa-lock input-icon"></i>
          </div>
          @error('password_confirmation') <div class="error-message" style="display:block">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="register-button">Cadastrar</button>

        <div class="login-link">
          Já tem uma conta? <a href="{{ route('login') }}">Faça login</a>
        </div>
      </form>
    </div>
  </div>
</x-layout>

<script src="/assets/js/mascaras.js"></script>
<script>
  document.getElementById('registerForm').addEventListener('submit', function(e){
    const p = document.getElementById('password').value;
    const c = document.getElementById('password_confirmation').value;
    if (p !== c) {
      e.preventDefault();
      alert('As senhas não coincidem.');
    }
  });
</script>

