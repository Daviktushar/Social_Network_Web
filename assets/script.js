$(function(){
    $('#editProfileBtn').click(function(){ $('#editProfile').show(); });
    $('#cancelEdit').click(function(){ $('#editProfile').hide(); });

    $('#profileForm').on('submit', function(e){
        e.preventDefault();
        var fd = new FormData(this);
        $.ajax({
            url: 'ajax/update_profile.php',
            type: 'POST',
            data: fd,
            contentType: false,
            processData: false,
            success: function(res){
                $('#editMsg').text(res);
                setTimeout(function(){ location.reload(); }, 800);
            }
        });
    });

    $('#postForm').on('submit', function(e){
        e.preventDefault();
        var fd = new FormData(this);
        $.ajax({
            url: 'ajax/add_post.php',
            type: 'POST',
            data: fd,
            contentType: false,
            processData: false,
            success: function(res){
                $('#postMsg').text(res);
                setTimeout(function(){ location.reload(); }, 700);
            }
        });
    });

    $(document).on('click', '.deleteBtn', function(){
        if(!confirm('Delete this post?')) return;
        var id = $(this).closest('.post').data('id');
        $.post('ajax/delete_post.php', {id:id}, function(res){
            alert(res);
            location.reload();
        });
    });

    $(document).on('click', '.likeBtn, .dislikeBtn', function(){
        var id = $(this).closest('.post').data('id');
        var action = $(this).hasClass('likeBtn') ? 'like' : 'dislike';
        $.post('ajax/like_post.php', {id:id, action:action}, function(res){
            location.reload();
        });
    });
});
