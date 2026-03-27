## Writeup 

### Flag : '''Securinets{B0yc0t_s4bl1t0}'''

this challenge is pretty simple and offers a great hint , you can see there is a photo fo the cookie monster , this implies that the cookies are the vulnerability , if we check the auth cookie we can see that it's base64 encoded and decoding gives us 'user' . We can go ahead and try encoding 'admin' in base64 replacing the ccurrent cookie with the new value and then refresh the page . This is enough to solve the challenge and give us the flag .
