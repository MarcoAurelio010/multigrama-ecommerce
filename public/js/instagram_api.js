var access_token = 'IGQVJYNXRxbTJ3cjNwUkJhTUtrM0gxbjU2OGFsYUZAsdnhZASjAwSE9RY2xCQUhHanRtWnlNaWNzd1RQZAS1idkRBX1NNUnowY2gzbENwLVBQaVdvNGM1bEhXVnFZAUGgtbVhvaVRwSGJaNW9xZA2w0bW5wQwZDZD'
                
var url = 'https://graph.instagram.com/me/media?access_token='+access_token+'&fields=media_url,media_type,caption,permalink'
var settings = {
    'cache': false,
    'dataType': "jsonp",
    "async": true,
    "crossDomain": true,
    "method": "GET",
    "headers": {
        "accept": "application/json",
        "Access-Control-Allow-Origin":"*"
    }
}

$.ajax( {settings,
    "url": url
} ).done(function (response) {
  let Alldata = response.data
  let container = document.querySelector('#instagram-feed')

  let justIMG = Alldata.filter(post => post.media_type === "IMAGE")

  justIMG.slice(0, 4).map(post => {
    let link = document.createElement("a")
    let img_post = document.createElement("img")
    
    link.setAttribute("class", "post_insta")
    link.setAttribute("href", post.permalink)
    link.setAttribute("target", "_blank")
    link.setAttribute("rel", "noopener")

    img_post.setAttribute("src", post.media_url )
    img_post.setAttribute("alt", "Stories do Instagram" )

    link.appendChild(img_post)

    if(container)
      container.appendChild(link);
  })
});