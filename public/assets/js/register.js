const { createApp } = Vue;

createApp({

    data() {

        return {

            form: {
                email: '',
                password: '',
            },

            notification: {

                show: false,
                message: '',
                type: '',

            },

        }
    },

    methods: {

        register() {

            axios.post('/api/register', {

                name: this.form.name,

                email: this.form.email,

                password: this.form.password,

                password_confirmation:
                    this.form.password_confirmation,

            })

            .then(response => {

                localStorage.setItem(
                    'token',
                    response.data.token
                );

                this.showNotification(
                    'Registration successful',
                    'success'
                );

                setTimeout(() => {

                    window.location.href = '/tickets';

                }, 1500);

            })

            .catch(error => {

                let message =
                    'Registration failed. Please try again.';

                if (
                    error.response &&
                    error.response.data &&
                    error.response.data.message
                ) {

                    message =
                        error.response.data.message;
                }

                this.showNotification(
                    message,
                    'error'
                );

            });

        },

        showNotification(message, type = 'success') {

            this.notification.show = true;

            this.notification.message = message;

            this.notification.type = type;

            setTimeout(() => {

                this.notification.show = false;

            }, 4000);

        },

    },

}).mount('#app');