// auto sluf
function generateSlug() {
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    // Replace spaces and commas with dashes, convert to lowercase
    const slug = titleInput.value.replace(/[\s,]+/g, '-').toLowerCase();
    slugInput.value = slug;
}

// image preview
function previewImage(event) {
    const file = event.target.files[0];
    const imagePreview = document.getElementById('imagePreview');

    if (file) {
        const reader = new FileReader();
        reader.onload = function() {
            imagePreview.src = reader.result;
            imagePreview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        imagePreview.src = '';
        imagePreview.style.display = 'none';
    }
}


// add faq

document.querySelector('.add-btn').addEventListener('click', function() {
    const faqContainer = document.getElementById('faq-container');

    // Create a new div for the new FAQ pair
    const newFaqPair = document.createElement('div');
    newFaqPair.className = 'row mb-3';

    // Add the question input
    const questionDiv = document.createElement('div');
    questionDiv.className = 'col-md-5';
    questionDiv.innerHTML = `
        <label class="form-label">FAQ Question</label>
        <input type="text" class="form-control" name="faq_ques[]">
    `;
    
    // Add the answer input
    const answerDiv = document.createElement('div');
    answerDiv.className = 'col-md-5';
    answerDiv.innerHTML = `
        <label class="form-label">FAQ Answer</label>
        <input type="text" class="form-control" name="faq_ans[]">
    `;

    // Create the remove button
    const removeBtnDiv = document.createElement('div');
    removeBtnDiv.className = 'col-md-2';
    const removeButton = document.createElement('button');
    removeButton.type = 'button';
    removeButton.className = 'remove-btn btn btn-danger';
    removeButton.textContent = 'Remove';
    
    // Add event listener to remove the FAQ pair
    removeButton.addEventListener('click', function() {
        faqContainer.removeChild(newFaqPair);
    });

    // Append the new inputs and button to the new div
    removeBtnDiv.appendChild(removeButton);
    newFaqPair.appendChild(questionDiv);
    newFaqPair.appendChild(answerDiv);
    newFaqPair.appendChild(removeBtnDiv);

    // Append the new FAQ pair to the container
    faqContainer.appendChild(newFaqPair);
});

// sgtate reviews 
document.querySelector('.rev-add-btn').addEventListener('click', function() {
    const reviewList = document.getElementById('review-list');

    // Create a new div for the new review inputs
    const newReviewContainer = document.createElement('div');
    newReviewContainer.className = 'row mb-3';

    // Add review input field
    const reviewDiv = document.createElement('div');
    reviewDiv.className = 'col-md-4';
    const reviewInput = document.createElement('input');
    reviewInput.type = 'text';
    reviewInput.className = 'form-control review-input';
    reviewInput.name = 'review[]';
    reviewDiv.appendChild(reviewInput);
    newReviewContainer.appendChild(reviewDiv);

    // Add review name input field
    const nameDiv = document.createElement('div');
    nameDiv.className = 'col-md-4';
    const nameInput = document.createElement('input');
    nameInput.type = 'text';
    nameInput.className = 'form-control name-input';
    nameInput.name = 'review_name[]';
    nameDiv.appendChild(nameInput);
    newReviewContainer.appendChild(nameDiv);

    // Add review image input field
    const imageDiv = document.createElement('div');
    imageDiv.className = 'col-md-3';
    const imageInput = document.createElement('input');
    imageInput.type = 'file';
    imageInput.className = 'form-control';
    imageInput.name = 'review_image[]';
    imageDiv.appendChild(imageInput);
    newReviewContainer.appendChild(imageDiv);

    // Create and add the Remove button
    const removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'remove-btn btn btn-danger';
    removeBtn.innerText = 'Remove';
    newReviewContainer.appendChild(removeBtn);

    // Append the new review container to the review list
    reviewList.appendChild(newReviewContainer);
});

// Event delegation for removing fields
document.getElementById('review-list').addEventListener('click', function(event) {
    if (event.target.classList.contains('remove-btn')) {
        event.target.parentElement.remove();
    }
});

// add and remove iteniary package 



