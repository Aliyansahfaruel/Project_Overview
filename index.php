<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cool Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-indigo-900 text-white p-6 hidden md:block">
            <h1 class="text-2xl font-bold mb-10 text-indigo-400">DevPanel</h1>
            <nav class="space-y-4">
                <a href="#" class="block py-2.5 px-4 rounded bg-indigo-800 transition"><i class="fas fa-home mr-2"></i> Dashboard</a>
                <a href="#" class="block py-2.5 px-4 rounded hover:bg-indigo-800 transition"><i class="fas fa-project-diagram mr-2"></i> Projects</a>
                <a href="#" class="block py-2.5 px-4 rounded hover:bg-indigo-800 transition"><i class="fas fa-cog mr-2"></i> Settings</a>
            </nav>
        </div>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <header class="flex justify-between items-center mb-10">
                <h2 class="text-3xl font-extrabold text-gray-900">Project Overview</h2>
                <button onclick="document.getElementById('modal').classList.toggle('hidden')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-full font-semibold shadow-lg transition">
                    + Add New Project
                </button>
            </header>

            <!-- Cards Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <p class="text-gray-500 text-sm font-medium">Total Projects</p>
                    <p class="text-2xl font-bold text-indigo-600">
                        <?php echo mysqli_num_rows(mysqli_query($conn, "SELECT id FROM projects")); ?>
                    </p>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-sm font-semibold text-gray-600">Project Name</th>
                            <th class="px-6 py-4 text-sm font-semibold text-gray-600">Category</th>
                            <th class="px-6 py-4 text-sm font-semibold text-gray-600">Status</th>
                            <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php
                        $res = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
                        while($row = mysqli_fetch_assoc($res)) {
                            $statusColor = ($row['status'] == 'Completed') ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700';
                        ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium"><?= $row['nama_projek'] ?></td>
                            <td class="px-6 py-4 text-gray-500"><?= $row['kategori'] ?></td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold <?= $statusColor ?>">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="aksi.php?hapus=<?= $row['id'] ?>" class="text-red-500 hover:text-red-700 transition" onclick="return confirm('Hapus projek ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Modal Form -->
    <div id="modal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full shadow-2xl">
            <h3 class="text-xl font-bold mb-4">Add New Project</h3>
            <form action="aksi.php" method="POST" class="space-y-4">
                <input type="text" name="nama_projek" placeholder="Project Name" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" required>
                <input type="text" name="kategori" placeholder="Category (e.g Web, Mobile)" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                <select name="status" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="Planning">Planning</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="document.getElementById('modal').classList.add('hidden')" class="px-4 py-2 text-gray-500">Cancel</button>
                    <button type="submit" name="simpan" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold">Create Project</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>