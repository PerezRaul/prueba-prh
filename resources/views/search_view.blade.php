<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Books and authors search engine</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Book and Author Search Engine</h1>

    <div class="bg-white p-6 rounded-lg shadow-md mb-8">
        <input type="text" id="searchInput" placeholder="Write a book name or author..."
               class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        <button onclick="performSearch()" class="mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
            Search
        </button>
    </div>

    <div id="results" class="grid grid-cols-1 md:grid-cols-2 gap-6">
    </div>
</div>

<script>
    async function performSearch() {
        const text = document.getElementById('searchInput').value;
        const container = document.getElementById('results');
        container.innerHTML = 'Loading...';

        try {
            const response = await fetch(`/api/search?text=${text}`);
            const data = await response.json();

            let html = '<div><h2 class="font-bold text-xl mb-4">Books</h2>';

            if (data.books.length === 0) {
                html += '<p class="text-gray-400 italic">No books found.</p>';
            }

            data.books.forEach(book => {
                html += `
                    <div class="bg-white p-4 mb-4 shadow-lg rounded-lg flex gap-4 items-center hover:scale-105 transition-transform">
                        <img src="${book.portada}" alt="Portada" class="w-20 h-28 object-cover rounded shadow-sm bg-gray-200" onerror="this.src='https://via.placeholder.com/150?text=No+Image'">
                        <div>
                            <h3 class="font-bold text-lg leading-tight">${book.titulo}</h3>
                            <p class="text-sm text-gray-600 mb-1">${book.autor}</p>
                            <span class="text-xs bg-gray-100 px-2 py-1 rounded text-gray-500">ISBN: ${book.isbn}</span>
                        </div>
                    </div>`;
            });
            html += '</div>';

            html += '<div><h2 class="font-bold text-xl mb-4 border-b-2 border-green-500 pb-2">Authors</h2>';

            if (data.authors.length === 0) {
                html += '<p class="text-gray-400 italic">No authors found.</p>';
            }

            data.authors.forEach(aut => {
                html += `
                    <div class="bg-green-50 p-5 mb-4 shadow rounded-lg border-l-4 border-green-500">
                        <span class="font-black text-green-900 text-lg uppercase tracking-wide">${aut.name}</span>
                        <p class="text-xs font-bold text-green-700 mt-2">Last two books:</p>
                        <div class="mt-3 space-y-3">
                            ${aut.last_books.map(last => `
                                <div class="flex items-center gap-2 bg-white p-2 rounded shadow-sm">
                                    <img src="${last.portada}" class="w-10 h-14 object-cover rounded" onerror="this.style.display='none'">
                                    <div>
                                        <p class="text-sm font-semibold">${last.titulo}</p>
                                        <p class="text-[10px] text-gray-400">${formatCustomDate(last.fecha_nov)}</p>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    </div>`;
            });
            html += '</div>';

            container.innerHTML = html;
        } catch (e) {
            container.innerHTML = 'Search error.';
        }
    }

    function formatCustomDate(dateStr) {
        if (!dateStr || dateStr.length < 8) return dateStr;

        const year = dateStr.substring(0, 4);
        const month = dateStr.substring(4, 6);
        const day = dateStr.substring(6, 8);

        const dateObj = new Date(year, month - 1, day);

        return new Intl.DateTimeFormat('es-ES', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        }).format(dateObj);
    }
</script>
</body>
</html>
