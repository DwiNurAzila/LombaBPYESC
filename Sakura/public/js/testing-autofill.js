/**
 * File Khusus Testing Demo
 * Tidak aktif saat APP_ENV=production.
 */

const testingUsers = {
    pelanggan: {
        email: 'pelanggan@sakura.test',
        password: 'password123'
    },
    vendor_approved: {
        email: 'vendor.approved@sakura.test',
        password: 'password123'
    },
    vendor_pending: {
        email: 'vendor.pending@sakura.test',
        password: 'password123'
    },
    admin: {
        email: 'admin@sakura.test',
        password: 'password123'
    }
};

function autoFillLogin(role) {
    const data = testingUsers[role];
    if (!data) return;

    const emailInput = document.querySelector('input[name="email"]');
    const passwordInput = document.querySelector('input[name="password"]');

    if (emailInput && passwordInput) {
        emailInput.value = data.email;
        passwordInput.value = data.password;

        emailInput.classList.add('ring-2', 'ring-green-400', 'bg-green-50');
        passwordInput.classList.add('ring-2', 'ring-green-400', 'bg-green-50');

        setTimeout(() => {
            emailInput.classList.remove('ring-2', 'ring-green-400', 'bg-green-50');
            passwordInput.classList.remove('ring-2', 'ring-green-400', 'bg-green-50');
        }, 1000);
    }
}
