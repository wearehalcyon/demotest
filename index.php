<?php include 'header.php'; ?>
        <main class="w-full">
            <div class="flex justify-center">
                <div class="block bg-white shadow w-120 rounded-xl p-4">
                    <h4 class="text-center font-bold text-2xl uppercase text-indigo-600">Add New Lead</h4>
                    <form id="form" class="block relative">
                        <div class="grid grid-cols-12 gap-x-4 gap-y-5">
                            <div class="col-span-12 xl:col-span-6">
                                <label for="firstName" class="cursor-pointer block text-xs font-semibold mb-1">
                                    First Name
                                </label>
                                <input id="firstName" type="text" name="firstName" placeholder="John" required class="outline-none border-2 border-transparent duration-200 focus:border-indigo-600 rounded-lg px-2 py-1 w-full bg-gray-100">
                            </div>
                            <div class="col-span-12 xl:col-span-6">
                                <label for="lastName" class="cursor-pointer block text-xs font-semibold mb-1">
                                    Last Name
                                </label>
                                <input id="lastName" type="text" name="lastName" placeholder="Doe" required class="outline-none border-2 border-transparent duration-200 focus:border-indigo-600 rounded-lg px-2 py-1 w-full bg-gray-100">
                            </div>
                            <div class="col-span-12 xl:col-span-6">
                                <label for="phone" class="cursor-pointer block text-xs font-semibold mb-1">
                                    Phone
                                </label>
                                <input id="phone" type="tel" name="phone" placeholder="+380..." required class="outline-none border-2 border-transparent duration-200 focus:border-indigo-600 rounded-lg px-2 py-1 w-full bg-gray-100">
                            </div>
                            <div class="col-span-12 xl:col-span-6">
                                <label for="email" class="cursor-pointer block text-xs font-semibold mb-1">
                                    Email
                                </label>
                                <input id="email" type="email" name="email" placeholder="example@mail.com" required class="outline-none border-2 border-transparent duration-200 focus:border-indigo-600 rounded-lg px-2 py-1 w-full bg-gray-100">
                            </div>
                            <div class="col-span-12">
                                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-800 text-white uppercase text-sm font-semibold rounded-lg p-2 cursor-pointer duration-200">
                                    Add Lead
                                </button>
                            </div>
                        </div>
                        <div id="response-message" class="hidden mt-4 p-3 rounded-lg text-sm transition-all duration-200 text-center"></div>
                    </form>
                </div>
            </div>
        </main>
        <footer class="w-full bg-white shadow text-center text-xs font-medium text-gray-500 p-3">
            Leads Test Project &copy <?php echo date('Y'); ?>
        </footer>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
    <script src="./js/app.js"></script>
</body>
</html>