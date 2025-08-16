// Sample book data dengan book code
let booksData = [
  {
    id: 1,
    title: "Laut Bercerita",
    author: "Leila S. Chudori",
    category: "Fiction",
    bookshelf: "1A",
    stock: 5,
    code: "BK-001",
  },
  {
    id: 2,
    title: "Bahasa Indonesia",
    author: "Kemendikbud",
    category: "Subjects",
    bookshelf: "3A",
    stock: 20,
    code: "BK-002",
  },
  {
    id: 3,
    title: "Sebuah Seni Untuk Bersikap...",
    author: "Mark Manson",
    category: "Non-Fiction",
    bookshelf: "2A",
    stock: 6,
    code: "BK-003",
  },
];

let filteredData = [...booksData];
let currentPage = 1;
let rowsPerPage = 10;
let currentCategory = "all";
let bookToDelete = null;

// Dropdown functionality
function initializeDropdowns() {
  // Category dropdown
  const categoryDropdown = document.getElementById("categoryDropdown");
  const categoryMenu = document.getElementById("categoryMenu");
  const categoryText = document.getElementById("categoryText");

  // Rows dropdown
  const rowsDropdown = document.getElementById("rowsDropdown");
  const rowsMenu = document.getElementById("rowsMenu");
  const rowsText = document.getElementById("rowsText");

  // Category dropdown events
  categoryDropdown.addEventListener("click", function (e) {
    e.preventDefault();
    categoryMenu.classList.toggle("show");
    rowsMenu.classList.remove("show");
  });

  // Rows dropdown events
  rowsDropdown.addEventListener("click", function (e) {
    e.preventDefault();
    rowsMenu.classList.toggle("show");
    categoryMenu.classList.remove("show");
  });

  // Category menu items
  categoryMenu.addEventListener("click", function (e) {
    if (e.target.classList.contains("dropdown-item-custom")) {
      e.preventDefault();
      const value = e.target.getAttribute("data-value");
      const text = e.target.textContent;
      categoryText.textContent = text;
      currentCategory = value;
      currentPage = 1;
      filterAndRenderBooks();
      categoryMenu.classList.remove("show");
    }
  });

  // Rows menu items
  rowsMenu.addEventListener("click", function (e) {
    if (e.target.classList.contains("dropdown-item-custom")) {
      e.preventDefault();
      const value = parseInt(e.target.getAttribute("data-value"));
      const text = e.target.textContent;
      rowsText.textContent = text;
      rowsPerPage = value;
      currentPage = 1;
      renderBooks();
      rowsMenu.classList.remove("show");
    }
  });

  // Close dropdowns when clicking outside
  document.addEventListener("click", function (e) {
    if (
      !categoryDropdown.contains(e.target) &&
      !categoryMenu.contains(e.target)
    ) {
      categoryMenu.classList.remove("show");
    }
    if (!rowsDropdown.contains(e.target) && !rowsMenu.contains(e.target)) {
      rowsMenu.classList.remove("show");
    }
  });
}

// Search functionality
function initializeSearch() {
  const searchInput = document.getElementById("searchInput");
  searchInput.addEventListener("input", function () {
    currentPage = 1;
    filterAndRenderBooks();
  });
}

// Filter books based on search and category
function filterAndRenderBooks() {
  const searchTerm = document.getElementById("searchInput").value.toLowerCase();

  filteredData = booksData.filter((book) => {
    const matchesSearch =
      book.title.toLowerCase().includes(searchTerm) ||
      book.author.toLowerCase().includes(searchTerm) ||
      book.category.toLowerCase().includes(searchTerm) ||
      book.code.toLowerCase().includes(searchTerm);

    const matchesCategory =
      currentCategory === "all" ||
      book.category.toLowerCase() === currentCategory.toLowerCase();

    return matchesSearch && matchesCategory;
  });

  renderBooks();
}

// Render books table
function renderBooks() {
  const tbody = document.getElementById("bookTableBody");
  const startIndex = (currentPage - 1) * rowsPerPage;
  const endIndex = startIndex + rowsPerPage;
  const currentBooks = filteredData.slice(startIndex, endIndex);

  tbody.innerHTML = "";

  currentBooks.forEach((book, index) => {
    const row = document.createElement("tr");
    row.innerHTML = `
                    <td>${startIndex + index + 1}</td>
                    <td>${book.title}</td>
                    <td>${book.author}</td>
                    <td>${book.category}</td>
                    <td>${book.bookshelf}</td>
                    <td>${book.stock}</td>
                    <td>
                        <a href="#" class="action-btn btn-edit" onclick="editBook(${
                          book.id
                        })">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="#" class="action-btn btn-delete" onclick="showDeleteModal(${
                          book.id
                        })">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    </td>
                `;
    tbody.appendChild(row);
  });

  updatePaginationInfo();
  renderPagination();
}

// Update pagination info
function updatePaginationInfo() {
  const totalItems = filteredData.length;
  const startItem = totalItems === 0 ? 0 : (currentPage - 1) * rowsPerPage + 1;
  const endItem = Math.min(currentPage * rowsPerPage, totalItems);

  const paginationInfo = document.getElementById("paginationInfo");
  paginationInfo.textContent = `Showing ${startItem} - ${endItem} of ${totalItems} data`;
}

// Render pagination
function renderPagination() {
  const totalPages = Math.ceil(filteredData.length / rowsPerPage);
  const paginationControls = document.getElementById("paginationControls");

  paginationControls.innerHTML = "";

  // First page button
  const firstBtn = createPageButton("«", 1, currentPage === 1);
  paginationControls.appendChild(firstBtn);

  // Previous button
  const prevBtn = createPageButton(
    "Previous",
    currentPage - 1,
    currentPage === 1
  );
  paginationControls.appendChild(prevBtn);

  // Page numbers
  const startPage = Math.max(1, currentPage - 2);
  const endPage = Math.min(totalPages, currentPage + 2);

  for (let i = startPage; i <= endPage; i++) {
    const pageBtn = createPageButton(i.toString(), i, false, i === currentPage);
    paginationControls.appendChild(pageBtn);
  }

  // Show ellipsis if needed
  if (endPage < totalPages) {
    const ellipsis = document.createElement("span");
    ellipsis.textContent = "...";
    ellipsis.className = "mx-2";
    paginationControls.appendChild(ellipsis);
  }

  // Next button
  const nextBtn = createPageButton(
    "Next",
    currentPage + 1,
    currentPage === totalPages || totalPages === 0
  );
  paginationControls.appendChild(nextBtn);

  // Last page button
  const lastBtn = createPageButton(
    "»",
    totalPages,
    currentPage === totalPages || totalPages === 0
  );
  paginationControls.appendChild(lastBtn);
}

// Create page button
function createPageButton(text, page, disabled = false, active = false) {
  const btn = document.createElement("a");
  btn.href = "#";
  btn.className = "page-btn";
  btn.textContent = text;

  if (disabled) {
    btn.classList.add("disabled");
  }

  if (active) {
    btn.classList.add("active");
  }

  if (!disabled) {
    btn.addEventListener("click", function (e) {
      e.preventDefault();
      if (page >= 1 && page <= Math.ceil(filteredData.length / rowsPerPage)) {
        currentPage = page;
        renderBooks();
      }
    });
  }

  return btn;
}

// Show delete modal
function showDeleteModal(bookId) {
  const book = booksData.find((b) => b.id === bookId);
  if (book) {
    bookToDelete = book;

    // Update modal content
    document.getElementById("modalBookTitle").textContent = book.title;
    document.getElementById("modalBookCode").textContent = book.code;
    document.getElementById("modalBookAuthor").textContent = book.author;

    // Show modal
    document.getElementById("deleteModal").classList.add("show");
    document.body.style.overflow = "hidden"; // Prevent background scroll
  }
}

// Close delete modal
function closeDeleteModal() {
  document.getElementById("deleteModal").classList.remove("show");
  document.body.style.overflow = "auto"; // Restore background scroll
  bookToDelete = null;
}

// Confirm delete book
function confirmDeleteBook() {
  if (bookToDelete) {
    const index = booksData.findIndex((book) => book.id === bookToDelete.id);
    if (index !== -1) {
      booksData.splice(index, 1);
      filterAndRenderBooks();

      // Show success message (you can customize this)
      alert(`Buku "${bookToDelete.title}" berhasil dihapus!`);

      closeDeleteModal();
    }
  }
}

// Edit book function
function editBook(bookId) {
  // Redirect to edit page or open modal
  alert(`Edit book dengan ID: ${bookId}`);
  // You can implement actual edit functionality here
  // Example: window.location.href = `edit-book.html?id=${bookId}`;
}

// Sidebar admin dropdown functionality
function initializeAdminDropdown() {
  const adminDropdownToggleElement =
    document.getElementById("adminDropdownMenu");
  const adminCollapseIcon = document.querySelector(
    ".sidebar-footer-admin .collapse-icon"
  );

  if (adminDropdownToggleElement && adminCollapseIcon) {
    adminDropdownToggleElement.addEventListener(
      "show.bs.collapse",
      function () {
        adminCollapseIcon.classList.remove("bi-chevron-down");
        adminCollapseIcon.classList.add("bi-chevron-up");
      }
    );

    adminDropdownToggleElement.addEventListener(
      "hide.bs.collapse",
      function () {
        adminCollapseIcon.classList.remove("bi-chevron-up");
        adminCollapseIcon.classList.add("bi-chevron-down");
      }
    );
  }
}

// Close modal when clicking outside
document.addEventListener("click", function (e) {
  const modal = document.getElementById("deleteModal");
  const modalContent = document.querySelector(".delete-modal-content");

  if (e.target === modal && !modalContent.contains(e.target)) {
    closeDeleteModal();
  }
});

// Close modal with Escape key
document.addEventListener("keydown", function (e) {
  if (e.key === "Escape") {
    closeDeleteModal();
  }
});

// Initialize everything when DOM is loaded
document.addEventListener("DOMContentLoaded", function () {
  initializeDropdowns();
  initializeSearch();
  initializeAdminDropdown();
  renderBooks();
});
