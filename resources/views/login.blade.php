<!DOCTYPE html>
<html>

<head>

    <title>Login</title>



</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    
    <div id="app">
        <div class="bg-white w-[400px] p-10 rounded-2xl shadow-2xl">

            <div class="text-center mb-8">

                <h1 class="text-4xl font-bold text-gray-800">
                    Ticket System
                </h1>

                <p class="text-gray-500 mt-2">
                    Sign in to your account
                </p>

            </div>

            <!-- Notification -->
            <div
                v-if="notification.show"
                class="bg-red-600 text-white p-3 rounded-lg mb-5">

                @{{ notification.message }}

            </div>

            <form @submit.prevent="login">

                <div class="mb-5">

                    <label
                        class="block mb-2 text-gray-700 font-medium">
                        Email
                    </label>

                    <input
                        v-model="form.email"
                        type="email"
                        placeholder="Enter your email"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >

                </div>

                <div class="mb-6">

                    <label
                        class="block mb-2 text-gray-700 font-medium"
                    >
                        Password
                    </label>

                    <input
                        v-model="form.password"
                        type="password"
                        placeholder="Enter your password"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >

                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold transition"
                >
                    Login
                </button>

            </form>

        </div>

    </div>
 
    <script src="assets/libs/vue.global.js"></script>
    <script src="assets/libs/axios.min.js"></script>
    <script src="assets/libs/tailwind_css_3_4.17"></script>
    <script src="assets/js/login.js"></script>


</body>

</html>