
function SignOut() {
  if (confirm("Are you sure you want to sign out?")) {
    console.log("User signed out successfully.");
  }
}

document.getElementById('searchButton').addEventListener('click', function() {
  performBookSearch();
});

document.getElementById('searchInput').addEventListener('keypress', function(event) {
  if (event.key === 'Enter') {
    performBookSearch();
  }
});

function performBookSearch() {
  var searchValue = document.getElementById('searchInput').value.trim().toLowerCase();
  var searchResults = document.getElementById('searchResults');
  searchResults.innerHTML = '';

  if (searchValue.length === 0) return;

  var books = [
    { title: 'The Great Gatsby', author: 'F. Scott Fitzgerald', image: 'https://covers.openlibrary.org/b/id/7222246-L.jpg' },
    { title: 'To Kill a Mockingbird', author: 'Harper Lee', image: 'https://covers.openlibrary.org/b/id/8228691-L.jpg' },
    { title: '1984', author: 'George Orwell', image: 'https://covers.openlibrary.org/b/id/7222246-L.jpg' },
    { title: 'Pride and Prejudice', author: 'Jane Austen', image: 'https://covers.openlibrary.org/b/id/8091016-L.jpg' },
    { title: 'The Catcher in the Rye', author: 'J.D. Salinger', image: 'https://covers.openlibrary.org/b/id/8231852-L.jpg' },
    { title: 'Moby-Dick', author: 'Herman Melville', image: 'https://covers.openlibrary.org/b/id/7222161-L.jpg' },
    { title: 'Brave New World', author: 'Aldous Huxley', image: 'https://covers.openlibrary.org/b/id/8775470-L.jpg' },
    { title: 'Animal Farm', author: 'George Orwell', image: 'https://covers.openlibrary.org/b/id/9644832-L.jpg' },
    { title: 'The Hobbit', author: 'J.R.R. Tolkien', image: 'https://covers.openlibrary.org/b/id/6979861-L.jpg' },
    { title: 'The Lord of the Rings', author: 'J.R.R. Tolkien', image: 'https://covers.openlibrary.org/b/id/8056591-L.jpg' }
  ];

  var filteredBooks = books.filter(function(book) {
    return book.title.toLowerCase().includes(searchValue) || book.author.toLowerCase().includes(searchValue);
  });

  if (filteredBooks.length === 0) {
    searchResults.innerHTML = '<li>No books found.</li>';
    return;
  }

  filteredBooks.forEach(function(book) {
    var li = document.createElement('li');

    var bookImage = document.createElement('img');
    bookImage.src = book.image;
    bookImage.alt = book.title;
    bookImage.className = 'bookImage';
    li.appendChild(bookImage);

    var bookInfo = document.createElement('div');
    var bookTitle = document.createElement('h3');
    bookTitle.textContent = book.title;
    var bookAuthor = document.createElement('p');
    bookAuthor.textContent = 'by ' + book.author;

    var borrowButton = document.createElement('button');
    borrowButton.textContent = 'Borrow';
    borrowButton.className = 'borrowButton';
    borrowButton.addEventListener('click', function() {
      openModal(book.title);
    });

    bookInfo.appendChild(bookTitle);
    bookInfo.appendChild(bookAuthor);
    bookInfo.appendChild(borrowButton);

    li.appendChild(bookInfo);
    searchResults.appendChild(li);
  });
}

// Modal Logic
var modal = document.getElementById('myModal');
var closeModal = document.getElementsByClassName('close')[0];
var modalText = document.getElementById('modalText');

function openModal(bookTitle) {
  modalText.textContent = '📖 You have borrowed "' + bookTitle + '".';
  modal.style.display = 'block';
}

closeModal.onclick = function() {
  modal.style.display = 'none';
}

window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = 'none';
  }
}

