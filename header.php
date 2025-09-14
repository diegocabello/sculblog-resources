<style>
.menu {
    width: 60px;
    text-align: center;
    user-select: none;
}
.menu-link {
    color: white;
}
.menu-link:hover {
    color: #dddddd;
}
.selected {
    font-weight: bold;
}
</style>
<div style="position: fixed; width: 100%; background-color: #0000cc; display: flex; flex-direction: row; justify-content: space-between; align-items: center;">
    <div style="display: flex; align-items: center;">
        <h1 style="padding: 10px; margin: 0px; color: white; font-size: 20px;"><a class="menu-link" href="/">Diego Cabello</a></h1>
        <div style="color: white; margin-left: 20px;" class="vert">
            <div class="menu">
                <a class="menu-link <?php echo ($page === 'coding') ? 'selected' : ''; ?>" href="/coding">Coding</a>
	    </div>
            <div class="menu">
                <a class="menu-link <?php echo ($page === 'essays') ? 'selected' : ''; ?>" href="/essays">Essays</a>
	    </div>
            <div class="menu">
                <a class="menu-link" href="/resume.pdf">Resume</a>
	    </div>
        </div>
    </div>
    <div style="margin-right: 80px;">
    </div>
</div>

