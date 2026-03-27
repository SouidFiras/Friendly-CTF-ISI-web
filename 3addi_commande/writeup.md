Writeup

**Flag:** `Securinets{T1_S4y3b_3L_C0MM4N3}`

---

you get a fake terminal on a webpage. It accepts a few commands: `ls`, `cat`, `grep`, `find`, `ping`.

That's it.

---

## Solving it

Run `ls` to see what's in the sandbox:

```
> ls
flag.txt
```

Then just read it:

```
> cat flag.txt
Securinets{T1_S4y3b_3L_C0MM4N3}
```

