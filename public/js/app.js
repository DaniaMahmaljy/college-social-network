
// Handle reply button clicks
const replyButtons = document.querySelectorAll('.reply-btn');
replyButtons.forEach(btn => {
  btn.addEventListener('click', () => {
    // Find the parent comment and nested-comments div
    const parentComment = btn.parentNode;
    const nestedComments = parentComment.querySelector('.nested-comments');

    // Create a form for the reply
    const formHtml = `
      <hr>
      <form>
        <div class="form-group">
          <label for="replyName">Name</label>
          <input type="text" class="form-control" id="replyName" placeholder="Enter your name">
        </div>
        <div class="form-group">
          <label for="replyBody">Reply</label>
          <textarea class="form-control" id="replyBody" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary reply-submit-btn">Submit</button>
      </form>
    `;

    // Add the form to the nested-comments div
    nestedComments.innerHTML += formHtml;

    // Handle form submission
    const replyForm = nestedComments.querySelector('form');
    replyForm.addEventListener('submit', (event) => {
      event.preventDefault(); // Prevent the form from submitting normally

      // Get the values from the form
      const replyName = replyForm.querySelector('#replyName').value;
      const replyBody = replyForm.querySelector('#replyBody').value;

      // Create a new nested comment element
      const nestedCommentHtml = `
        <div class="comment">
          <h6>${replyName}</h6>
          <p>${replyBody}</p>
        </div>
      `;

      // Add the nested comment to the nested-comments div
      nestedComments.innerHTML += nestedCommentHtml;

      // Reset the form
      replyForm.reset();
    });
  });
});



