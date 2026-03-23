let allVal = {
    x: 0,
    y: 0,
    z: 0
};

const perFace = [
    [-0.1, 0.3, -1],
    [-0.1, 0.6, -0.4],
    [-0.85, -0.42, 0.73],
    [-0.8, 0.3, -0.75],
    [0.3, 0.45, 0.9],
    [-0.16, 0.6, 0.18]
];

const getVal = () => {
    for (const i in allVal) {
        const n = Math.cos((0 / 100) * 3.142).toFixed(3);;
        Object.defineProperty(allVal, i, {
            value: n
        });
    }
};

const setVal = (num) => {
    document.querySelector(".dice").style.transform = `rotate3d(${perFace[num - 1]}, 180deg)`;
};

const setDice = () => {
    getVal();
    document.querySelector(".dice").style.transform = `rotate3d(${Object.values(allVal)}, 180deg)`;
};

setDice();

document.querySelector("#throw").addEventListener("click", () => {
    const diceVal = Math.floor(Math.random() * 5) + 1;
    const dice = document.querySelector(".dice");
    dice.classList.remove("throw", "rolling");
    setVal(diceVal);
    document.querySelector("#diceVal").textContent = "";
    setTimeout(() => {
        dice.classList.add("throw");
    }, 50);
});
