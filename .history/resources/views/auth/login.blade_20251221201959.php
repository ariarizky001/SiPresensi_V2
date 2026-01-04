P

@push('styles')
<style>
.login-box {
    width: 400px;
}

.siabsen-title {
    font-size: 3.5rem;
    font-weight: 700;
    letter-spacing: -1px;
    margin: 0;
    filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.1));
}

.siabsen-subtitle {
    font-size: 1.1rem;
    font-weight: 400;
    letter-spacing: 1px;
    margin: 0;
    position: relative;
    display: inline-block;
}

.siabsen-subtitle:before,
.siabsen-subtitle:after {
    content: '';
    position: absolute;
    height: 1px;
    background: #dee2e6;
    top: 50%;
    width: 30px;
}

.siabsen-subtitle:before {
    right: 100%;
    margin-right: 15px;
}

.siabsen-subtitle:after {
    left: 100%;
    margin-left: 15px;
}

.login-card-body {
    border-radius: 10px;
}

.card {
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
    border: none;
    border-radius: 10px;
}

.input-group-text {
    border-radius: 5px;
}

.form-control {
    border-radius: 5px;
}

.btn {
    border-radius: 5px;
}

.alert {
    border-radius: 5px;
}

.alert ul {
    padding-left: 20px;
}

.login-box-msg {
    font-size: 0.95rem;
}

/* Animation for the title */
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.login-logo {
    animation: fadeInDown 0.5s ease-out;
}
</style>
@endpush
@endsection
