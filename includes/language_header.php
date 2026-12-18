
<div class="language-selector">
    <form method="GET">
        <select name="lang" onchange="this.form.submit()">

            <option value="en" <?= $currentLanguage === 'en' ? 'selected' : '' ?>>
                English
            </option>

            <option value="gu" <?= $currentLanguage === 'gu' ? 'selected' : '' ?>>
                ગુજરાતી
            </option>

            <option value="hi" <?= $currentLanguage === 'hi' ? 'selected' : '' ?>>
                हिंदी
            </option>

        </select>
    </form>
</div>
