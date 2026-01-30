import React from "react";

export function TimeWidget() {
  const [time, setTime] = React.useState("");

  React.useEffect(() => {
    fetch("/api/index.php/time")
      .then(r => r.json())
      .then(d => setTime(d.iso));
  }, []);

  return <div>Server time: {time}</div>;
}