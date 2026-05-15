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

                    }

                }
            },

            methods: {

                login() {

                    axios.post('/api/login', {

                        email: this.form.email,
                        password: this.form.password,

                    })

                    .then(response => {

                        localStorage.setItem(
                            'token',
                            response.data.token
                        );

                        window.location.href = '/tickets';

                    })

                    .catch(() => {

                        this.notification.show = true;

                        this.notification.message =
                            'Invalid email or password';

                    });

                }

            }

        }).mount('#app');

