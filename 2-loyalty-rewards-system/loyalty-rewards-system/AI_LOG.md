# AI Log
> Replace with YOUR real interactions (5–10, at least 2 genuine AI mistakes). Things worth checking in AI output for this project:
1. **Code reuse:** AI often writes `SELECT` then `UPDATE` (race condition). Test with two tabs; fix = single atomic `UPDATE … WHERE redeemed_by IS NULL`.
2. **Code storage:** AI may store plain codes or use plain `sha256` (brute-forceable). Fix = HMAC with secret pepper.
3. **Weak randomness:** `rand()`/`uniqid()` instead of `random_int()`.
4. **Authorization:** admin page checked login but not role.
5. **Points:** balance column vs ledger — check refunds and double-spend.
For each: prompt, AI output, what was wrong, how you noticed, how you fixed it.
