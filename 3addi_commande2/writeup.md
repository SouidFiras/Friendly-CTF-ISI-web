Writeup

**Flag:** `Securinets{bt4l4_is_c4ll1ng}`

---

same fake terminal as before. Same commands. Except this time when you type `ls` you get back some garbage ascii stuff.

Something is clearly messing with the input.

Typing anything gets you garbage , so the whatever you run gets some kind of treatment or decoding before the fake terminal runs it .

after some messing around and trying a lot of stuff we can notice that :

1. Your input gets **base64 decoded**
2. Then the result gets **reversed**

So `ls` decoded from base64 is nonsense, and then reversed is more nonsense.

To get `ls` to actually execute, you need to work backwards:

- Reverse `ls` → `sl`
- Base64 encode `sl` → `c2w=`

Send `c2w=` and the server decodes it to `sl`, reverses it back to `ls`, and runs it.


For each command, reverse it then base64 encode it.

**ls:**
```
reverse("ls") = "sl"
base64("sl")  = c2w=
```
Send `c2w=`, get the directory listing → `flag.txt` is there.

**cat flag.txt:**
```
reverse("cat flag.txt") = "txt.galf tac"
base64("txt.galf tac") = dHh0LmdhbGYgdGFj
```
Send `dHh0LmdhbGYgdGFj`, get the flag.
