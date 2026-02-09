#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n,t,a;
  int currentloser,currentWinner;
  scanf("%d %d %d",&n,&t,&a);
  int remain = n - t - a;
  if (t > a) {
	currentloser = a;
	currentWinner = t;
  } else if (t < a) {
	currentloser = t;
	currentWinner = a;
  } else {
	puts("No");
	return 0;
  }
  if (currentloser+remain >= currentWinner) {
	puts("No");
  } else {
	puts("Yes");
  }
  return 0;
}
