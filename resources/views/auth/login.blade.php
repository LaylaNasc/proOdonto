<x-layout pageTitle="Login" :fullScreen="true">
    <a href="{{ url()->previous() }}" class="back-button">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div class="login-container">
        <div class="brand-section">
            <div class="brand-logo">PRÓ ODONTO</div>
            <div class="brand-subtitle">Clínica Odontológica</div>
            <div class="brand-icon">
                <i class="fas fa-tooth"></i>
            </div>
            <div class="brand-description">
                Sistema de gestão odontológica completo para sua clínica. Acesso seguro para profissionais e pacientes.
            </div>
        </div>

        <div class="login-section">
            <h2 class="login-title">Acessar Sistema</h2>

            <form id="loginForm" method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label for="cpf">CPF</label>
                    <div class="input-with-icon">
                        <input type="text" id="cpf" name="cpf" placeholder="Digite seu CPF" required>
                        <i class="fas fa-user input-icon"></i>
                    </div>
                    <div class="error-message" id="cpf-error">CPF inválido</div>
                    @error('cpf')
                        <div class="error-message" style="display:block">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">
                    <label for="password">Senha</label>
                    <div class="input-with-icon">
                        <input type="password" id="password" name="password" placeholder="Digite sua senha" required>
                        <i class="fas fa-lock input-icon"></i>
                    </div>
                    <div class="error-message" id="password-error">Senha incorreta</div>
                    @error('password')
                        <div class="error-message" style="display:block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember_me" name="remember">
                        <label for="remember_me">Lembrar-me</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="forgot-password">Esqueceu sua senha?</a>
                </div>

                <button type="submit" class="login-button">Entrar</button>
            </form>

            <div class="footer">
                &copy; {{ date('Y') }} PRÓ ODONTO. Todos os direitos reservados.
            </div>
        </div>
    </div>
</x-layout>

<script src="/assets/js/mascaras.js"></script>
