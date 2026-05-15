<!DOCTYPE html>
<html>

<head>

    <title>Register</title>

</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-5">

    <div id="app">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-10">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-gray-800">
                    Create Account
                </h1>

                <p class="text-gray-500 mt-3">

                    Register to access the Ticket System

                </p>

            </div>
            <div
                v-if="notification.show"
                :class="notification.type === 'success'
                        ? 'bg-green-600'
                        : 'bg-red-600'
                "
                class="text-white p-4 rounded-xl mb-6"
            >

                @{{ notification.message }}

            </div>

            <form @submit.prevent="register">

                <div class="mb-5">

                    <label class="block mb-2 font-semibold text-gray-700">
                        Email
                    </label>

                    <input
                        v-model="form.email"
                        type="email"
                        placeholder="Enter your email"
                        class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >

                </div>
                <div class="mb-5">

                    <label class="block mb-2 font-semibold text-gray-700">
                        Password
                    </label>

                    <input
                        v-model="form.password"
                        type="password"
                        placeholder="Enter your password"
                        class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >

                </div>
                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-xl font-semibold text-lg transition"
                >

                    Register

                </button>

            </form>
            <p class="text-center text-gray-500 mt-8">

                Already have an account?

                <a
                    href="/login"
                    class="text-blue-600 font-semibold"
                >
                    Login
                </a>

            </p>

        </div>

    </div>
    <script src="assets/libs/vue.global.js"></script>
    <script src="assets/libs/axios.min.js"></script>
    <script src="assets/libs/tailwind_css_3_4.17"></script>
    <script src="/assets/js/register.js"></script>


</body>

</html>