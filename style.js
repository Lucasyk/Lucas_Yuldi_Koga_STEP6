const name = document.getElementById("name");
const companyName = document.getElementById("companyName");
const email = document.getElementById("email");
const age = document.getElementById("age");
const message = document.getElementById("message");
const submitBtn = document.getElementById("submitBtn");
const colorBtn = document.querySelector("#bgcChangeBtn");
const footer = document.querySelector("footer");
const colors = ["blue", "red", "yellow", "gray"];
let nextCount = 0;

submitBtn.addEventListener("click", (e) => {
	if (
		name.value == "" ||
		companyName.value == "" ||
		email.value == "" ||
		age.value == "" ||
		message.value == ""
	) {
		e.preventDefault();
		alert("必須項目が未入力です。入力内容をご確認ください。");
		return;
	}
	const confirmed = window.confirm(
		`下記の内容を本当に送信しますか？\n\n
    お名前\u27A1\uFE0F${name.value}\n
    会社名\u27A1\uFE0F${companyName.value}\n
    メールアドレス\u27A1\uFE0F${email.value}\n
    年齢\u27A1\uFE0F${age.value}\n
    お問い合わせ内容\u27A1\uFE0F${message.value}`,
	);
	if (!confirmed) {
		e.preventDefault();
		return;
	}
});

colorBtn.addEventListener("click", () => {
	//reset class
	footer.classList.remove(...footer.classList);
	//add next class
	footer.classList.add(colors[nextCount]);
	//get next count
	nextCount = (nextCount + 1) % colors.length;
});
